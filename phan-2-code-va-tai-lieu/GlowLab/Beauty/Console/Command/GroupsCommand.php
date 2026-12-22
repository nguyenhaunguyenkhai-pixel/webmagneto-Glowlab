<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use GlowLab\Beauty\Model\Groups\Catalog;
use GlowLab\Beauty\Model\Reward\Policy;
use Magento\Catalog\Api\Data\TierPriceInterfaceFactory;
use Magento\Catalog\Api\TierPriceStorageInterface;
use Magento\CatalogRule\Model\Flag;
use Magento\CatalogRule\Model\ResourceModel\Rule\CollectionFactory as CatalogRuleCollectionFactory;
use Magento\CatalogRule\Model\RuleFactory as CatalogRuleFactory;
use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Framework\App\Area;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\State;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as CartRuleCollectionFactory;
use Magento\SalesRule\Model\RuleFactory as CartRuleFactory;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:groups - names the customer groups and creates their programs: spa partner quantity prices,
 * the student code, VIP free delivery and the sales in Model/Groups/Catalog.php. Safe to run again; it also re-applies
 * the catalog price rules, which cron would do each night.
 */
class GroupsCommand extends Command
{
    /** Catalog price rule made in the admin on 2026-12-22, reused as the first VIP sale rule. */
    private const ADMIN_RULE = 'VIP VERSION';
    private const FREE_DELIVERY = 'GlowLab VIP free delivery';
    private const STUDENT_RULE = 'GlowLab student code';
    private const INDEXERS = ['catalogrule_rule', 'catalogrule_product', 'catalog_product_price'];

    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly ResourceConnection $resource,
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly TierPriceStorageInterface $tierPrices,
        private readonly TierPriceInterfaceFactory $tierPriceFactory,
        private readonly CartRuleFactory $cartRuleFactory,
        private readonly CartRuleCollectionFactory $cartRuleCollectionFactory,
        private readonly CatalogRuleFactory $catalogRuleFactory,
        private readonly CatalogRuleCollectionFactory $catalogRuleCollectionFactory,
        private readonly IndexerRegistry $indexerRegistry,
        private readonly Flag $flag
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:groups')->setDescription('Customer groups and their sales and programs');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->appState->emulateAreaCode(Area::AREA_ADMINHTML, function () use ($output): void {
            $ids = $this->renameGroups($output);
            $this->spaPrices($output);
            $this->cartRules($ids, $output);
            $this->sales($ids, $output);
            $this->reindex($output);
        });
        return Command::SUCCESS;
    }

    /** @return array<string, int> group code => id */
    private function renameGroups(OutputInterface $output): array
    {
        foreach (Catalog::RENAMES as $id => $code) {
            $group = $this->groupRepository->getById($id);
            if ($group->getCode() !== $code) {
                $output->writeln("Group $id: {$group->getCode()} -> $code");
                $this->groupRepository->save($group->setCode($code));
            }
        }
        $db = $this->resource->getConnection();
        $ids = $db->fetchPairs($db->select()->from(
            $this->resource->getTableName('customer_group'),
            ['customer_group_code', 'customer_group_id']
        ));
        return array_map('intval', $ids);
    }

    private function spaPrices(OutputInterface $output): void
    {
        $db = $this->resource->getConnection();
        $skus = $db->fetchCol($db->select()
            ->from($this->resource->getTableName('catalog_product_entity'), 'sku')
            ->where('type_id = ?', 'simple')
            ->where('sku LIKE ?', 'GL-%'));
        $free = array_merge(...array_column(Policy::GROUPS, 'skus'));
        $prices = [];
        foreach (array_diff($skus, $free) as $sku) {
            $prices[] = $this->tierPriceFactory->create()
                ->setSku($sku)
                ->setPrice(Catalog::SPA_PERCENT)
                ->setPriceType('discount')
                ->setWebsiteId(0)
                ->setCustomerGroup(Catalog::SPA)
                ->setQuantity(Catalog::SPA_QTY);
        }
        foreach ($this->tierPrices->update($prices) as $error) {
            $output->writeln('<error>' . $error->getMessage() . '</error>');
        }
        $output->writeln('Spa partner prices: ' . count($prices) . ' products');
    }

    private function cartRules(array $ids, OutputInterface $output): void
    {
        $skincare = (int)$this->resource->getConnection()->fetchOne(
            'SELECT entity_id FROM ' . $this->resource->getTableName('catalog_category_entity_varchar')
            . " WHERE store_id = 0 AND value = 'skincare' AND attribute_id = (SELECT attribute_id FROM "
            . $this->resource->getTableName('eav_attribute') . " WHERE attribute_code = 'url_key' AND entity_type_id = 3)"
        );
        $this->cartRule(self::STUDENT_RULE, [
            'coupon_type' => 2,
            'coupon_code' => Catalog::STUDENT_COUPON,
            'customer_group_ids' => [$ids[Catalog::STUDENT]],
            'discount_amount' => Catalog::STUDENT_PERCENT,
            'sort_order' => 10,
            'actions' => [
                '1' => ['type' => \Magento\SalesRule\Model\Rule\Condition\Product\Combine::class, 'aggregator' => 'all', 'value' => '1'],
                '1--1' => [
                    'type' => \Magento\SalesRule\Model\Rule\Condition\Product::class,
                    'attribute' => 'category_ids',
                    'operator' => '()',
                    'value' => (string)$skincare,
                ],
            ],
        ], $output);
        $this->cartRule(self::FREE_DELIVERY, [
            'coupon_type' => 1,
            'customer_group_ids' => [$ids[Catalog::VIP]],
            'discount_amount' => 0,
            // 1 = free for the matching items (all of them). Flat rate only honours free shipping set on items.
            'simple_free_shipping' => 1,
            'sort_order' => 20,
        ], $output);
    }

    private function cartRule(string $name, array $data, OutputInterface $output): void
    {
        if ($this->cartRuleCollectionFactory->create()->addFieldToFilter('name', $name)->getSize()) {
            return;
        }
        $rule = $this->cartRuleFactory->create();
        $rule->loadPost($data + [
            'name' => $name,
            'is_active' => 1,
            'simple_action' => 'by_percent',
            'website_ids' => [(int)$this->storeManager->getStore('default')->getWebsiteId()],
            'stop_rules_processing' => 0,
        ]);
        $rule->save();
        $output->writeln("Cart rule: $name");
    }

    private function sales(array $ids, OutputInterface $output): void
    {
        $members = array_map(fn (string $code) => $ids[$code], Catalog::MEMBERS);
        foreach (Catalog::SALES as $key => $sale) {
            foreach (['vip' => [$ids[Catalog::VIP]], 'members' => $members] as $audience => $groups) {
                $window = $sale[$audience];
                $name = 'GlowLab ' . $sale['title'] . ($audience === 'vip' ? ' - VIP' : ' - members');
                $rule = $this->catalogRule($name, $key === 'year-end' && $audience === 'vip');
                $rule->loadPost([
                    'name' => $name,
                    'description' => "Model/Groups/Catalog.php: $key, $audience",
                    'is_active' => 1,
                    'website_ids' => [(int)$this->storeManager->getStore('default')->getWebsiteId()],
                    'customer_group_ids' => $groups,
                    'from_date' => $window['from'],
                    'to_date' => $window['to'],
                    'simple_action' => 'by_percent',
                    'discount_amount' => $window['percent'],
                    'stop_rules_processing' => 1,
                    'sort_order' => 10,
                    'conditions' => [
                        '1' => ['type' => \Magento\CatalogRule\Model\Rule\Condition\Combine::class, 'aggregator' => 'all', 'value' => '1'],
                    ],
                ]);
                $rule->save();
                $output->writeln("Catalog rule: $name ({$window['from']} - {$window['to']}, {$window['percent']}%)");
            }
        }
    }

    private function catalogRule(string $name, bool $reuseAdminRule): \Magento\CatalogRule\Model\Rule
    {
        foreach ($reuseAdminRule ? [$name, self::ADMIN_RULE] : [$name] as $candidate) {
            $found = $this->catalogRuleCollectionFactory->create()->addFieldToFilter('name', $candidate)->getFirstItem();
            if ($found->getId()) {
                return $this->catalogRuleFactory->create()->load($found->getId());
            }
        }
        return $this->catalogRuleFactory->create();
    }

    /** No cron here: apply the rules now and clear the admin's "rules not applied" notice. */
    private function reindex(OutputInterface $output): void
    {
        foreach (self::INDEXERS as $code) {
            $this->indexerRegistry->get($code)->reindexAll();
        }
        $this->flag->loadSelf()->setState(0)->save();
        $output->writeln('Rules applied: ' . implode(', ', self::INDEXERS));
    }
}

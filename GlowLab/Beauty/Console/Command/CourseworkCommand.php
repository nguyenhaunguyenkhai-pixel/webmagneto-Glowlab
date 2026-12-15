<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use GlowLab\Beauty\Model\Reward\Policy;
use GlowLab\Beauty\Setup\Patch\Data\AddCosmeticAttributes;
use Magento\Catalog\Api\Data\TierPriceInterfaceFactory;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Api\TierPriceStorageInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Action;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Cms\Model\PageFactory;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use Magento\Customer\Api\Data\GroupInterfaceFactory;
use Magento\ConfigurableProduct\Helper\Product\Options\Factory as OptionsFactory;
use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Area;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\State;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Module\Dir\Reader;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;
use Magento\SalesRule\Model\RuleFactory;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:coursework - product types, samples and minis, VIP prices, cart rules and CMS pages.
 * Safe to run again. Run after glowlab:seed and glowlab:vietnamize, then glowlab:images.
 */
class CourseworkCommand extends Command
{
    private const STORES = ['default' => 'vi', 'en' => 'en', 'zh' => 'zh', 'fr' => 'fr'];
    private const VIP = 'VIP';
    private const VIP_PERCENT = 10;
    private const COUPON = 'GLOWTHANKS';
    public const WELCOME_COUPON = 'GLOWNEW';

    private array $data;

    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly Reader $moduleReader,
        private readonly File $file,
        private readonly EavConfig $eavConfig,
        private readonly ResourceConnection $resource,
        private readonly ProductFactory $productFactory,
        private readonly ProductResource $productResource,
        private readonly Action $productAction,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly GroupInterfaceFactory $groupFactory,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly TierPriceStorageInterface $tierPrices,
        private readonly TierPriceInterfaceFactory $tierPriceFactory,
        private readonly RuleFactory $ruleFactory,
        private readonly RuleCollectionFactory $ruleCollectionFactory,
        private readonly PageFactory $pageFactory,
        private readonly PageCollectionFactory $pageCollectionFactory,
        private readonly EavSetupFactory $eavSetupFactory,
        private readonly OptionsFactory $optionsFactory,
        private readonly ProductRepositoryInterface $productRepository
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:coursework')->setDescription('Create samples, promotions and content pages');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->appState->emulateAreaCode(Area::AREA_ADMINHTML, function () use ($output): void {
                $path = $this->moduleReader->getModuleDir('', 'GlowLab_Beauty') . '/data/coursework.json';
                $this->data = json_decode($this->file->fileGetContents($path), true, 16, JSON_THROW_ON_ERROR);
                $this->storeManager->setCurrentStore(0);
                $this->ensureOptions('gl_product_type', array_keys($this->data['types']));
                $this->ensureOptions('gl_shade', $this->data['configurable']['GL-FOUNDATION']['shades']);
                $this->ensureOptions('gl_volume', array_merge(...array_map(
                    'array_keys',
                    array_values(array_filter(array_column($this->data['items'], 'sizes')))
                )));
                $this->optionLabels();
                $this->newProducts($output);
                $this->existingProducts();
                $vip = $this->vipGroup();
                $this->vipPrices($output);
                $this->cartRules($vip, $output);
                $this->pages($output);
            });
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
        $output->writeln('<info>Done. Run glowlab:images, indexer:reindex and cache:flush.</info>');
        return Command::SUCCESS;
    }

    private function optionLabels(): void
    {
        $db = $this->resource->getConnection();
        $values = $this->resource->getTableName('eav_attribute_option_value');
        $labels = $this->resource->getTableName('eav_attribute_label');
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'gl_product_type');
        foreach (self::STORES as $code => $language) {
            $storeId = (int)$this->storeManager->getStore($code)->getId();
            $db->delete($labels, ['attribute_id = ?' => $attribute->getId(), 'store_id = ?' => $storeId]);
            $db->insert($labels, [
                'attribute_id' => $attribute->getId(),
                'store_id' => $storeId,
                'value' => $this->data['typeLabel'][$language],
            ]);
            foreach ($this->data['types'] as $admin => $translations) {
                $optionId = $this->optionId('gl_product_type', $admin);
                $db->delete($values, ['option_id = ?' => $optionId, 'store_id = ?' => $storeId]);
                $db->insert($values, ['option_id' => $optionId, 'store_id' => $storeId, 'value' => $translations[$language]]);
            }
        }
    }

    private function ensureOptions(string $code, array $labels): void
    {
        $attributeId = (int)$this->eavConfig->getAttribute(Product::ENTITY, $code)->getId();
        $missing = array_filter($labels, fn (string $label) => !$this->optionId($code, $label));
        if ($missing) {
            $this->eavSetupFactory->create()->addAttributeOption(['attribute_id' => $attributeId, 'values' => array_values($missing)]);
            $this->eavConfig->clear();
        }
    }

    /**
     * A product sold in several sizes or shades. A simple product created earlier is turned into one.
     *
     * @param array<string, int|float> $variants option label => price
     */
    private function configurable(OutputInterface $output, string $sku, array $item, string $code, array $variants): void
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, $code);
        $childIds = [];
        $values = [];
        foreach ($variants as $label => $price) {
            $optionId = $this->optionId($code, (string)$label);
            $childSku = $sku . '-' . strtoupper(str_replace(' ', '-', (string)$label));
            $childIds[] = $this->create($output, $childSku, [
                'visible' => false,
                'price' => $price,
                'size' => $code === 'gl_volume' ? (string)$label : $item['size'],
                'name' => array_map(fn (string $name) => "$name - $label", $item['name']),
            ] + $item, [$code => $optionId]);
            $values[] = ['label' => (string)$label, 'attribute_id' => $attribute->getId(), 'value_index' => $optionId];
        }
        $link = function (Product $product) use ($attribute, $code, $values, $childIds): void {
            $extension = $product->getExtensionAttributes();
            $extension->setConfigurableProductOptions($this->optionsFactory->create([[
                'attribute_id' => $attribute->getId(),
                'code' => $code,
                'label' => $attribute->getDefaultFrontendLabel(),
                'position' => 0,
                'values' => $values,
            ]]));
            $extension->setConfigurableProductLinks($childIds);
            $product->setExtensionAttributes($extension);
        };
        if (!$this->productResource->getIdBySku($sku)) {
            $this->create($output, $sku, $item, [], 'configurable', $link);
            return;
        }
        $product = $this->productRepository->get($sku, true, 0, true);
        if ($product->getTypeId() !== 'simple') {
            return;
        }
        $product->setTypeId('configurable')->setTierPrices([]);
        $product->setData('gl_size', $item['size']);
        $product->setData('stock_data', ['use_config_manage_stock' => 1, 'is_in_stock' => 1]);
        $link($product);
        $this->productRepository->save($product);
        $output->writeln("$sku now has options");
    }

    private function optionId(string $code, string $label): int
    {
        return (int)$this->eavConfig->getAttribute(Product::ENTITY, $code)->getSource()->getOptionId($label);
    }

    private function newProducts(OutputInterface $output): void
    {
        foreach ($this->data['items'] as $sku => $item) {
            if (isset($item['sizes'])) {
                $this->configurable($output, $sku, $item, 'gl_volume', $item['sizes']);
            } else {
                $this->create($output, $sku, $item);
            }
        }
        $foundation = $this->data['configurable']['GL-FOUNDATION'];
        $this->configurable(
            $output,
            'GL-FOUNDATION',
            $foundation,
            'gl_shade',
            array_fill_keys($foundation['shades'], $foundation['price'])
        );
    }

    /**
     * Creates the product when it is missing and writes its texts for every store view.
     */
    private function create(
        OutputInterface $output,
        string $sku,
        array $item,
        array $extra = [],
        string $type = 'simple',
        ?\Closure $configure = null
    ): int {
        if (!$this->productResource->getIdBySku($sku)) {
            $db = $this->resource->getConnection();
            $setId = (int)$db->fetchOne($db->select()
                ->from($this->resource->getTableName('eav_attribute_set'), 'attribute_set_id')
                ->where('attribute_set_name = ?', AddCosmeticAttributes::SET_NAME));
            $categories = [];
            // Free items and variants stay out of category pages.
            if ($item['visible']) {
                foreach (array_merge([$item['category']], empty($item['new']) ? [] : ['new-arrivals']) as $urlKey) {
                    $categories[] = $this->categoryCollectionFactory->create()
                        ->addAttributeToFilter('url_key', $urlKey)
                        ->getFirstItem()
                        ->getId();
                }
            }
            $product = $this->productFactory->create();
            $product->setSku($sku)
                ->setName($item['name']['en'])
                ->setTypeId($type)
                ->setAttributeSetId($setId)
                ->setStatus(Status::STATUS_ENABLED)
                ->setVisibility($item['visible'] ? Visibility::VISIBILITY_BOTH : Visibility::VISIBILITY_NOT_VISIBLE)
                ->setPrice($item['price'])
                ->setWebsiteIds(array_keys($this->storeManager->getWebsites()));
            $product->addData($extra + array_filter([
                'url_key' => strtolower($sku),
                'category_ids' => array_filter($categories),
                'tax_class_id' => 2,
                'gl_brand' => 'GlowLab',
                'gl_origin' => 'Vietnam',
                'gl_expiry' => '36 months',
                'gl_size' => $item['size'],
                'gl_ingredients' => $item['ingredients'],
                'gl_how_to_use' => $item['how']['en'],
                // Samples and minis share one concern; the photographed range has none.
                'gl_skin_concern' => empty($item['new']) ? (string)$this->optionId('gl_skin_concern', 'Dehydration') : '',
                'gl_product_type' => $this->optionId('gl_product_type', $item['type']),
                'gl_skin_type' => implode(',', array_map(
                    fn (string $skin) => $this->optionId('gl_skin_type', $skin),
                    $item['skin']
                )),
            ]));
            $product->setData('stock_data', ['use_config_manage_stock' => 1, 'qty' => 500, 'is_in_stock' => 1]);
            if ($configure) {
                $configure($product);
                $this->productRepository->save($product);
            } else {
                $this->productResource->save($product);
            }
            $output->writeln("Created $sku");
        }
        $id = (int)$this->productResource->getIdBySku($sku);
        foreach (['' => 'en'] + self::STORES as $code => $language) {
            $texts = ['name' => $item['name'][$language], 'gl_how_to_use' => $item['how'][$language]];
            if (isset($item['about'])) {
                $texts['short_description'] = $item['about'][$language];
                $texts['description'] = $item['about'][$language];
            }
            $storeId = $code === '' ? 0 : (int)$this->storeManager->getStore($code)->getId();
            $this->productAction->updateAttributes([$id], $texts, $storeId);
        }
        return $id;
    }

    private function existingProducts(): void
    {
        foreach ($this->data['existing'] as $sku => $values) {
            $id = (int)$this->productResource->getIdBySku($sku);
            if (!$id) {
                continue;
            }
            $set = ['gl_product_type' => $this->optionId('gl_product_type', $values[0])];
            if (isset($values[1]) && !$this->productResource->getAttributeRawValue($id, 'gl_ingredients', 0)) {
                $set['gl_ingredients'] = $values[1];
            }
            $this->productAction->updateAttributes([$id], $set, 0);
            if (!isset($values[2]) || $this->productResource->getAttributeRawValue($id, 'gl_how_to_use', 0)) {
                continue;
            }
            $this->productAction->updateAttributes([$id], ['gl_how_to_use' => $values[2]['en']], 0);
            foreach (self::STORES as $code => $language) {
                $this->productAction->updateAttributes(
                    [$id],
                    ['gl_how_to_use' => $values[2][$language]],
                    (int)$this->storeManager->getStore($code)->getId()
                );
            }
        }
    }

    private function vipGroup(): int
    {
        $criteria = $this->searchCriteriaBuilder->addFilter('customer_group_code', self::VIP)->create();
        foreach ($this->groupRepository->getList($criteria)->getItems() as $group) {
            return (int)$group->getId();
        }
        $group = $this->groupFactory->create();
        $group->setCode(self::VIP)->setTaxClassId(3);
        return (int)$this->groupRepository->save($group)->getId();
    }

    private function vipPrices(OutputInterface $output): void
    {
        $db = $this->resource->getConnection();
        $skus = $db->fetchCol($db->select()
            ->from($this->resource->getTableName('catalog_product_entity'), 'sku')
            ->where('type_id = ?', 'simple')
            ->where('sku LIKE ?', 'GL-%'));
        $free = array_merge(...array_column(Policy::GROUPS, 'skus'));
        $prices = [];
        foreach (array_diff($skus, $free) as $sku) {
            $price = $this->tierPriceFactory->create();
            $price->setSku($sku)
                ->setPrice(self::VIP_PERCENT)
                ->setPriceType('discount')
                ->setWebsiteId(0)
                ->setCustomerGroup(self::VIP)
                ->setQuantity(1);
            $prices[] = $price;
        }
        foreach ($this->tierPrices->update($prices) as $error) {
            $output->writeln('<error>' . $error->getMessage() . '</error>');
        }
        $output->writeln('VIP prices: ' . count($prices) . ' products');
    }

    private function cartRules(int $vip, OutputInterface $output): void
    {
        $everyone = [0, 1, 2, 3, $vip];
        $free = [
            'sample' => 'GlowLab free samples',
            'gift' => 'GlowLab free mini gift',
            'big' => 'GlowLab milestone gift',
        ];
        foreach ($free as $key => $name) {
            // No subtotal condition: Magento 2.4.9 would measure it on the free SKUs only. Policy holds the thresholds.
            $group = Policy::GROUPS[$key];
            $this->rule($name, [
                'coupon_type' => 1,
                'customer_group_ids' => $everyone,
                'discount_amount' => 100,
                'sort_order' => 1,
                'actions' => [
                    '1' => ['type' => \Magento\SalesRule\Model\Rule\Condition\Product\Combine::class, 'aggregator' => 'all', 'value' => '1'],
                    '1--1' => [
                        'type' => \Magento\SalesRule\Model\Rule\Condition\Product::class,
                        'attribute' => 'sku',
                        'operator' => '()',
                        'value' => implode(',', $group['skus']),
                    ],
                ],
            ], $output);
        }
        // Fixed amount off the order; Plugin/MilestoneDiscount.php decides who gets it.
        $this->rule(Policy::DISCOUNT_RULE, [
            'coupon_type' => 1,
            'customer_group_ids' => $everyone,
            'simple_action' => 'cart_fixed',
            'discount_amount' => Policy::BIG_DISCOUNT,
            'sort_order' => 2,
        ], $output);
        // Coupons are made one by one when a customer spends points.
        $this->rule(\GlowLab\Beauty\Model\Points\Policy::RULE_NAME, [
            'coupon_type' => 2,
            'use_auto_generation' => 1,
            'customer_group_ids' => $everyone,
            'discount_amount' => \GlowLab\Beauty\Model\Points\Policy::REDEEM_PERCENT,
            'sort_order' => 10,
        ], $output);
        // Shown by the voucher popup outside Tet.
        $this->rule('GlowLab welcome coupon', [
            'coupon_type' => 2,
            'coupon_code' => self::WELCOME_COUPON,
            'uses_per_customer' => 1,
            'customer_group_ids' => $everyone,
            'discount_amount' => 5,
            'sort_order' => 10,
        ], $output);
        $this->rule('GlowLab thank you coupon', [
            'coupon_type' => 2,
            'coupon_code' => self::COUPON,
            'uses_per_customer' => 1,
            'customer_group_ids' => [1, $vip],
            'discount_amount' => 5,
            'sort_order' => 10,
        ], $output);
    }

    private function rule(string $name, array $data, OutputInterface $output): void
    {
        if ($this->ruleCollectionFactory->create()->addFieldToFilter('name', $name)->getSize()) {
            return;
        }
        $rule = $this->ruleFactory->create();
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

    private function pages(OutputInterface $output): void
    {
        foreach (self::STORES as $code => $language) {
            $storeId = (int)$this->storeManager->getStore($code)->getId();
            foreach ($this->data['pages'][$language] as $identifier => $content) {
                $exists = $this->pageCollectionFactory->create()
                    ->addFieldToFilter('identifier', $identifier)
                    ->addStoreFilter($storeId, false)
                    ->getSize();
                if ($exists) {
                    continue;
                }
                $page = $this->pageFactory->create();
                $page->setData([
                    'identifier' => $identifier,
                    'title' => $content['title'],
                    'content_heading' => $content['title'],
                    'meta_title' => $content['title'] . ' | GlowLab',
                    'meta_description' => $content['description'],
                    'content' => $content['body'],
                    'page_layout' => '1column',
                    'is_active' => 1,
                    'stores' => [$storeId],
                ]);
                $page->save();
                $output->writeln("Page $identifier ($code)");
            }
        }
    }
}

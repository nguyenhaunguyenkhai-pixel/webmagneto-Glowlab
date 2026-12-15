<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use GlowLab\Beauty\Model\Tet\Settings;
use GlowLab\Beauty\Setup\Patch\Data\AddCosmeticAttributes;
use Magento\Bundle\Api\Data\LinkInterfaceFactory;
use Magento\Bundle\Api\Data\OptionInterfaceFactory;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Model\Product\Action;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Category as CategoryResource;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Cms\Model\PageFactory;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\State;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Module\Dir\Reader;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;
use Magento\SalesRule\Model\RuleFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:tet - Tet gift category, three gift boxes, the lì xì coupon and the schedule page.
 * Safe to run again. Run after glowlab:coursework, then glowlab:images.
 */
class TetCommand extends Command
{
    private const STORES = ['default' => 'vi', 'en' => 'en', 'zh' => 'zh', 'fr' => 'fr'];
    private const BOX_PRICE_PERCENT = 85;
    private const COUPON_RULE = 'GlowLab Tet li xi';

    private array $data;

    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly Reader $moduleReader,
        private readonly File $file,
        private readonly ResourceConnection $resource,
        private readonly ScopeConfigInterface $config,
        private readonly CategoryFactory $categoryFactory,
        private readonly CategoryResource $categoryResource,
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly ProductFactory $productFactory,
        private readonly ProductResource $productResource,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly Action $productAction,
        private readonly OptionInterfaceFactory $optionFactory,
        private readonly LinkInterfaceFactory $linkFactory,
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly RuleFactory $ruleFactory,
        private readonly RuleCollectionFactory $ruleCollectionFactory,
        private readonly PageFactory $pageFactory,
        private readonly PageCollectionFactory $pageCollectionFactory
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:tet')->setDescription('Create the Tet gift boxes, coupon and schedule page');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->appState->emulateAreaCode(Area::AREA_ADMINHTML, function () use ($output): void {
                $path = $this->moduleReader->getModuleDir('', 'GlowLab_Beauty') . '/data/tet.json';
                $this->data = json_decode($this->file->fileGetContents($path), true, 16, JSON_THROW_ON_ERROR);
                $this->storeManager->setCurrentStore(0);
                $categoryId = $this->category($output);
                foreach ($this->data['boxes'] as $sku => $box) {
                    $this->box($output, $sku, $box, $categoryId);
                }
                $this->coupon($output);
                $this->pages($output);
            });
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
        $output->writeln('<info>Done. Run glowlab:images, indexer:reindex and cache:flush.</info>');
        return Command::SUCCESS;
    }

    private function category(OutputInterface $output): int
    {
        $existing = $this->categoryCollectionFactory->create()
            ->addAttributeToFilter('url_key', Settings::GIFT_CATEGORY)
            ->getFirstItem();
        if (!$existing->getId()) {
            $rootId = (int)$this->storeManager->getDefaultStoreView()->getRootCategoryId();
            $category = $this->categoryFactory->create();
            $category->setName($this->data['category']['en'])
                ->setParentId($rootId)
                ->setIsActive(true)
                ->setIncludeInMenu(true)
                ->setData('is_anchor', 1)
                ->setData('url_key', Settings::GIFT_CATEGORY);
            $existing = $this->categoryRepository->save($category);
            $output->writeln('Category ' . Settings::GIFT_CATEGORY);
        }
        $id = (int)$existing->getId();
        foreach (self::STORES as $code => $language) {
            $category = $this->categoryFactory->create();
            $category->setStoreId((int)$this->storeManager->getStore($code)->getId());
            $this->categoryResource->load($category, $id);
            $category->setName($this->data['category'][$language]);
            $this->categoryResource->saveAttribute($category, 'name');
        }
        return $id;
    }

    private function box(OutputInterface $output, string $sku, array $box, int $categoryId): void
    {
        if (!$this->productResource->getIdBySku($sku)) {
            $setId = (int)$this->resource->getConnection()->fetchOne(
                $this->resource->getConnection()->select()
                    ->from($this->resource->getTableName('eav_attribute_set'), 'attribute_set_id')
                    ->where('attribute_set_name = ?', AddCosmeticAttributes::SET_NAME)
            );
            $options = [];
            foreach ($box['skus'] as $position => $itemSku) {
                $link = $this->linkFactory->create();
                $link->setSku($itemSku)->setQty(1)->setCanChangeQuantity(0)->setIsDefault(true)->setPosition($position + 1);
                $option = $this->optionFactory->create();
                $option->setTitle((string)$this->productRepository->get($itemSku)->getName())
                    ->setType('select')
                    ->setRequired(true)
                    ->setPosition($position + 1)
                    ->setProductLinks([$link]);
                $options[] = $option;
            }
            $product = $this->productFactory->create();
            $product->setSku($sku)
                ->setName($box['name']['en'])
                ->setTypeId('bundle')
                ->setAttributeSetId($setId)
                ->setStatus(Status::STATUS_ENABLED)
                ->setVisibility(Visibility::VISIBILITY_BOTH)
                ->setWebsiteIds(array_keys($this->storeManager->getWebsites()));
            $product->addData([
                'url_key' => strtolower($sku),
                'category_ids' => [$categoryId],
                'price_type' => 0,
                'sku_type' => 0,
                'weight_type' => 0,
                'shipment_type' => 0,
                'price_view' => 0,
                'special_price' => self::BOX_PRICE_PERCENT,
                'special_to_date' => (string)$this->config->getValue('glowlab/tet/end_date', ScopeInterface::SCOPE_STORE),
                'tax_class_id' => 2,
                'gl_brand' => 'GlowLab',
                'stock_data' => ['use_config_manage_stock' => 1, 'is_in_stock' => 1],
            ]);
            $extension = $product->getExtensionAttributes();
            $extension->setBundleProductOptions($options);
            $product->setExtensionAttributes($extension);
            $this->productRepository->save($product);
            $output->writeln("Created $sku");
        }
        $id = (int)$this->productResource->getIdBySku($sku);
        foreach (['' => 'en'] + self::STORES as $code => $language) {
            $this->productAction->updateAttributes(
                [$id],
                ['name' => $box['name'][$language], 'description' => $box['about'][$language], 'short_description' => $box['about'][$language]],
                $code === '' ? 0 : (int)$this->storeManager->getStore($code)->getId()
            );
        }
    }

    private function coupon(OutputInterface $output): void
    {
        if ($this->ruleCollectionFactory->create()->addFieldToFilter('name', self::COUPON_RULE)->getSize()) {
            return;
        }
        $groups = [];
        foreach ($this->groupRepository->getList($this->searchCriteriaBuilder->create())->getItems() as $group) {
            $groups[] = (int)$group->getId();
        }
        $rule = $this->ruleFactory->create();
        $rule->loadPost([
            'name' => self::COUPON_RULE,
            'is_active' => 1,
            'coupon_type' => 2,
            'coupon_code' => (string)$this->config->getValue('glowlab/tet/coupon', ScopeInterface::SCOPE_STORE) ?: 'GLOWTET',
            'uses_per_customer' => 1,
            'customer_group_ids' => $groups,
            'website_ids' => [(int)$this->storeManager->getStore('default')->getWebsiteId()],
            'simple_action' => 'by_percent',
            'discount_amount' => 8,
            'sort_order' => 11,
            'stop_rules_processing' => 0,
            'to_date' => (string)$this->config->getValue('glowlab/tet/end_date', ScopeInterface::SCOPE_STORE),
        ]);
        $rule->save();
        $output->writeln('Coupon rule');
    }

    private function pages(OutputInterface $output): void
    {
        foreach (self::STORES as $code => $language) {
            $storeId = (int)$this->storeManager->getStore($code)->getId();
            $exists = $this->pageCollectionFactory->create()
                ->addFieldToFilter('identifier', Settings::SCHEDULE_PAGE)
                ->addStoreFilter($storeId, false)
                ->getSize();
            if ($exists) {
                continue;
            }
            $content = $this->data['pages'][$language];
            $page = $this->pageFactory->create();
            $page->setData([
                'identifier' => Settings::SCHEDULE_PAGE,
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
            $output->writeln("Page schedule ($code)");
        }
    }
}

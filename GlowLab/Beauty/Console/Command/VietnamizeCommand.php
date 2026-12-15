<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use Magento\Catalog\Api\Data\ProductLinkInterfaceFactory;
use Magento\Catalog\Api\ProductLinkRepositoryInterface;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Action as ProductAction;
use Magento\Catalog\Model\ResourceModel\Category as CategoryResource;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\CatalogUrlRewrite\Model\Category\Plugin\Store\View as CatalogStoreUrls;
use Magento\CmsUrlRewrite\Plugin\Cms\Model\Store\View as CmsStoreUrls;
use Magento\Directory\Model\CurrencyFactory;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\Storage\WriterInterface as ConfigWriter;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\State;
use Magento\Framework\Escaper;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Module\Dir\Reader as ModuleDirReader;
use Magento\Review\Model\RatingFactory;
use Magento\Store\Model\ResourceModel\Store as StoreResource;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreFactory;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:vietnamize - creates the language store views and writes their texts
 * from data/lang/*.json. Safe to run again. Admin (default) labels stay English because
 * glowlab:seed looks options up by them.
 */
class VietnamizeCommand extends Command
{
    private const VARIANTS = [
        'GL-LIPSTICK-ROSE-NUDE', 'GL-LIPSTICK-CORAL', 'GL-LIPSTICK-CLASSIC-RED',
        'GL-PERFUME-30ML', 'GL-PERFUME-50ML', 'GL-PERFUME-100ML',
    ];

    // Default rate used only when no USD to VND rate exists yet.
    private const VND_PER_USD = 25000;

    // store view code => [language file, locale, name shown in the switcher]
    private const STORES = [
        'default' => ['vi', 'vi_VN', 'Tiếng Việt'],
        'en' => ['en', 'en_US', 'English'],
        'zh' => ['zh', 'zh_Hans_CN', '中文'],
        'fr' => ['fr', 'fr_FR', 'Français'],
    ];

    // Each product suggests the next routine step, or a companion item.
    private const RELATED = [
        'GL-REMOVER' => ['GL-CLEANSER'],
        'GL-CLEANSER' => ['GL-TONER'],
        'GL-TONER' => ['GL-SERUM', 'GL-SERUM-HA'],
        'GL-SERUM' => ['GL-CREAM'],
        'GL-SERUM-HA' => ['GL-CREAM'],
        'GL-CREAM' => ['GL-REMOVER'],
        'GL-MASCARA' => ['GL-LIPSTICK'],
        'GL-LIPSTICK' => ['GL-MASCARA'],
        'GL-LOTION' => ['GL-PERFUME'],
        'GL-PERFUME' => ['GL-LOTION'],
    ];

    // Chosen once when the "new arrivals" category is created; the admin panel decides after that.
    private const NEW_ARRIVALS_KEY = 'new-arrivals';
    private const NEW_ARRIVALS = ['GL-SERUM-HA', 'GL-TONER', 'GL-LIPSTICK'];

    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly ResourceConnection $resource,
        private readonly EavConfig $eavConfig,
        private readonly CategoryFactory $categoryFactory,
        private readonly CategoryResource $categoryResource,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly ProductResource $productResource,
        private readonly ProductAction $productAction,
        private readonly ProductLinkRepositoryInterface $linkRepository,
        private readonly ProductLinkInterfaceFactory $linkFactory,
        private readonly ModuleDirReader $moduleReader,
        private readonly File $file,
        private readonly Escaper $escaper,
        private readonly CurrencyFactory $currencyFactory,
        private readonly StoreFactory $storeFactory,
        private readonly StoreResource $storeResource,
        private readonly ConfigWriter $configWriter,
        private readonly CatalogStoreUrls $catalogStoreUrls,
        private readonly CmsStoreUrls $cmsStoreUrls,
        private readonly RatingFactory $ratingFactory
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:vietnamize')->setDescription('Create language store views and texts for the GlowLab demo catalog');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->appState->emulateAreaCode(Area::AREA_ADMINHTML, function () use ($output): void {
                $this->storeManager->setCurrentStore(0);
                $this->newArrivals();
                $order = 0;
                $ratingLabels = [];
                foreach (self::STORES as $code => [$language, $locale, $name]) {
                    $texts = $this->texts($language);
                    $storeId = $this->store($code, $name, $order++);
                    $this->storeConfig($storeId, $locale, $texts['config']);
                    $this->categories($storeId, $texts['categories']);
                    $this->attributes($storeId, $texts['attributes']);
                    $this->products($storeId, $texts, $output);
                    $ratingLabels[$storeId] = $texts['rating'];
                }
                $this->shared($output);
                $this->starRating($ratingLabels);
                // Keep a rate that was already set, for example in the admin panel.
                if (!$this->currencyFactory->create()->load('USD')->getRate('VND')) {
                    $this->currencyFactory->create()->saveRates(['USD' => ['VND' => self::VND_PER_USD]]);
                }
            });
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
        $output->writeln('<info>Languages are ready. Run indexer:reindex and cache:flush.</info>');
        return Command::SUCCESS;
    }

    private function store(string $code, string $name, int $order): int
    {
        $store = $this->storeFactory->create();
        $this->storeResource->load($store, $code, 'code');
        if (!$store->getId()) {
            $default = $this->storeManager->getStore('default');
            $store->setCode($code)
                ->setWebsiteId($default->getWebsiteId())
                ->setGroupId($default->getStoreGroupId())
                ->setIsActive(1);
        }
        $store->setName($name)->setSortOrder($order);
        $this->storeResource->save($store);
        $this->storeManager->reinitStores();
        $this->urlRewrites((int)$store->getId());
        return (int)$store->getId();
    }

    /**
     * Magento builds URL rewrites for a new store view with plugins that only load in the admin panel,
     * so run them here for a store view that has none yet.
     */
    private function urlRewrites(int $storeId): void
    {
        $db = $this->resource->getConnection();
        $select = $db->select()
            ->from($this->resource->getTableName('url_rewrite'), 'url_rewrite_id')
            ->where('store_id = ?', $storeId)
            ->limit(1);
        if ($db->fetchOne($select)) {
            return;
        }
        $store = $this->storeFactory->create();
        $this->storeResource->load($store, $storeId);
        $store->isObjectNew(true);
        $this->catalogStoreUrls->beforeSave($this->storeResource, $store);
        $this->catalogStoreUrls->afterSave($this->storeResource, $this->storeResource);
        $this->cmsStoreUrls->afterSave($this->storeResource, $this->storeResource, $store);
    }

    private function storeConfig(int $storeId, string $locale, array $texts): void
    {
        $values = [
            'general/locale/code' => $locale,
            'currency/options/default' => 'VND',
            'design/header/welcome' => $texts['welcome'],
            'design/footer/copyright' => $texts['copyright'],
            'carriers/flatrate/title' => $texts['shipping_title'],
            'carriers/flatrate/name' => $texts['shipping_name'],
            'payment/cashondelivery/title' => $texts['cod_title'],
            'payment/cashondelivery/instructions' => $texts['cod_instructions'],
            'payment/banktransfer/title' => $texts['bank_title'],
            'payment/banktransfer/instructions' => $texts['bank_instructions'],
            'payment/glowlab_ewallet/title' => $texts['wallet_title'],
        ];
        foreach ($values as $path => $value) {
            $this->configWriter->save($path, $value, ScopeInterface::SCOPE_STORES, $storeId);
        }
    }

    private function categories(int $storeId, array $names): void
    {
        foreach ($names as $urlKey => $name) {
            $id = $this->categoryCollectionFactory->create()
                ->addAttributeToFilter('url_key', $urlKey)
                ->getFirstItem()
                ->getId();
            if (!$id) {
                continue;
            }
            // Save only the name, so URL keys and rewrites are untouched.
            $category = $this->categoryFactory->create();
            $category->setStoreId($storeId);
            $this->categoryResource->load($category, $id);
            $category->setName($name);
            $this->categoryResource->saveAttribute($category, 'name');
        }
    }

    private function newArrivals(): void
    {
        $existing = $this->categoryCollectionFactory->create()
            ->addAttributeToFilter('url_key', self::NEW_ARRIVALS_KEY);
        if ($existing->getSize()) {
            return;
        }
        $positions = [];
        foreach (self::NEW_ARRIVALS as $position => $sku) {
            $id = (int)$this->productResource->getIdBySku($sku);
            if ($id) {
                $positions[$id] = $position + 1;
            }
        }
        $rootId = (int)$this->storeManager->getStore('default')->getRootCategoryId();
        $parent = $this->categoryFactory->create();
        $this->categoryResource->load($parent, $rootId);

        $category = $this->categoryFactory->create();
        $category->setStoreId(0)
            ->setName('New Arrivals')
            ->setUrlKey(self::NEW_ARRIVALS_KEY)
            ->setIsActive(true)
            ->setIncludeInMenu(true)
            ->setIsAnchor(true)
            ->setAttributeSetId($category->getDefaultAttributeSetId())
            ->setParentId($rootId)
            ->setPath($parent->getPath())
            ->setPostedProducts($positions);
        $this->categoryResource->save($category);
    }

    /**
     * Magento only shows stars for criteria assigned to a store view, so assign one to all of them.
     */
    private function starRating(array $labels): void
    {
        $rating = $this->ratingFactory->create()->load('Quality', 'rating_code');
        if ($rating->getId()) {
            $rating->setStores(array_keys($labels))->setRatingCodes($labels)->setIsActive(1)->save();
        }
    }

    private function attributes(int $storeId, array $attributes): void
    {
        $db = $this->resource->getConnection();
        foreach ($attributes as $code => ['label' => $label, 'options' => $options]) {
            $attributeId = (int)$this->eavConfig->getAttribute(Product::ENTITY, $code)->getId();
            if (!$attributeId) {
                continue;
            }
            $table = $this->resource->getTableName('eav_attribute_label');
            $db->delete($table, ['attribute_id = ?' => $attributeId, 'store_id = ?' => $storeId]);
            $db->insert($table, ['attribute_id' => $attributeId, 'store_id' => $storeId, 'value' => $label]);

            $valueTable = $this->resource->getTableName('eav_attribute_option_value');
            $select = $db->select()
                ->from(['v' => $valueTable], ['value', 'option_id'])
                ->join(['o' => $this->resource->getTableName('eav_attribute_option')], 'o.option_id = v.option_id', [])
                ->where('o.attribute_id = ?', $attributeId)
                ->where('v.store_id = ?', 0);
            $ids = $db->fetchPairs($select);
            foreach ($options as $admin => $translated) {
                if (!isset($ids[$admin])) {
                    continue;
                }
                $db->delete($valueTable, ['option_id = ?' => (int)$ids[$admin], 'store_id = ?' => $storeId]);
                $db->insert($valueTable, [
                    'option_id' => (int)$ids[$admin], 'store_id' => $storeId, 'value' => $translated,
                ]);
            }
        }
    }

    private function products(int $storeId, array $texts, OutputInterface $output): void
    {
        foreach ($texts['products'] as $sku => $content) {
            $id = (int)$this->productResource->getIdBySku($sku);
            if (!$id) {
                $output->writeln("<comment>Product $sku not found</comment>");
                continue;
            }
            $this->productAction->updateAttributes([$id], [
                'short_description' => $content['intro'],
                'description' => $this->description($content, $texts['headings']),
                'gl_texture' => $content['texture'],
                'gl_size' => $content['size'],
                'gl_how_to_use' => $content['how'],
                'gl_origin' => $texts['origin'],
                'gl_expiry' => $texts['expiry'],
            ], $storeId);
        }
    }

    /**
     * Values that are the same for every language: English fallbacks for the admin scope and related products.
     */
    private function shared(OutputInterface $output): void
    {
        $english = $this->texts('en');
        $ids = [];
        foreach (array_keys($english['products']) as $sku) {
            $ids[$sku] = (int)$this->productResource->getIdBySku($sku);
        }
        $ids = array_filter($ids);
        if (!$ids) {
            $output->writeln('<comment>No demo products found</comment>');
            return;
        }
        // Colour and size variants have no texts of their own but carry the same common attributes.
        $variants = array_filter(array_map(
            fn (string $sku): int => (int)$this->productResource->getIdBySku($sku),
            self::VARIANTS
        ));
        $this->productAction->updateAttributes(
            array_merge(array_values($ids), $variants),
            // Certifications are cleared: they are claims that need paperwork. Add real ones in the admin panel.
            ['gl_brand' => 'GlowLab', 'gl_certifications' => '', 'gl_origin' => $english['origin'], 'gl_expiry' => $english['expiry']],
            0
        );
        // English is the fallback in the admin scope.
        $this->products(0, $english, $output);
        foreach (self::RELATED as $sku => $related) {
            foreach ($related as $position => $linkedSku) {
                if (!isset($ids[$sku], $ids[$linkedSku])) {
                    continue;
                }
                $link = $this->linkFactory->create();
                $link->setSku($sku)
                    ->setLinkedProductSku($linkedSku)
                    ->setLinkType('related')
                    ->setPosition($position + 1);
                $this->linkRepository->save($link);
            }
        }
    }

    /**
     * Copy shipped with the module: texture and use only, no treatment claims.
     */
    private function texts(string $language): array
    {
        $path = $this->moduleReader->getModuleDir('', 'GlowLab_Beauty') . "/data/lang/$language.json";
        return json_decode($this->file->fileGetContents($path), true, 16, JSON_THROW_ON_ERROR);
    }

    private function description(array $content, array $headings): string
    {
        $e = fn (string $text): string => (string)$this->escaper->escapeHtml($text);
        $list = fn (array $items): string => '<ul>' . implode('', $items) . '</ul>';
        $heading = fn (string $key): string => '<h3>' . $e($headings[$key]) . '</h3>';
        $ingredients = [];
        foreach ($content['ingredients'] as $name => $role) {
            $ingredients[] = '<li><strong>' . $e($name) . '</strong>: ' . $e($role) . '</li>';
        }
        return '<p>' . $e($content['about']) . '</p>'
            . $heading('suits') . '<p>' . $e($content['suits']) . '</p>'
            . $heading('ingredients') . $list($ingredients)
            . $heading('how') . '<p>' . $e($content['how']) . '</p>'
            . $heading('notes')
            . $list(array_map(fn (string $note): string => '<li>' . $e($note) . '</li>', $content['notes']));
    }
}

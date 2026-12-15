<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use GlowLab\Beauty\Setup\Patch\Data\AddCosmeticAttributes;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\ConfigurableProduct\Helper\Product\Options\Factory as OptionsFactory;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory as SetCollectionFactory;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:seed - creates demo categories and products. Existing SKUs are skipped.
 */
class SeedCommand extends Command
{
    private int $setId = 0;

    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly CategoryFactory $categoryFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly ProductFactory $productFactory,
        private readonly ProductResource $productResource,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly OptionsFactory $optionsFactory,
        private readonly EavConfig $eavConfig,
        private readonly SetCollectionFactory $setCollectionFactory
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:seed')->setDescription('Create GlowLab demo categories and products');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->appState->emulateAreaCode(Area::AREA_ADMINHTML, function () use ($output) {
                $this->seed($output);
            });
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
        $output->writeln('<info>GlowLab demo data is ready.</info>');
        return Command::SUCCESS;
    }

    private function seed(OutputInterface $output): void
    {
        $rootId = (int)$this->storeManager->getDefaultStoreView()->getRootCategoryId();
        $this->storeManager->setCurrentStore(0);

        $set = $this->setCollectionFactory->create()
            ->setEntityTypeFilter((int)$this->eavConfig->getEntityType(Product::ENTITY)->getId())
            ->addFieldToFilter('attribute_set_name', AddCosmeticAttributes::SET_NAME)
            ->getFirstItem();
        $this->setId = (int)$set->getId();
        if (!$this->setId) {
            throw new LocalizedException(__('Attribute set not found. Run bin/magento setup:upgrade first.'));
        }

        $categories = [];
        foreach (['skincare' => 'Skincare', 'makeup' => 'Makeup', 'bodycare' => 'Bodycare', 'perfume' => 'Perfume'] as $key => $name) {
            $categories[$key] = $this->ensureCategory($rootId, $key, $name);
        }

        // sku, name, price (store base currency), category, routine step, skin types, concerns, ingredients
        $all = ['Oily', 'Dry', 'Sensitive', 'Combination', 'Normal'];
        $products = [
            ['GL-REMOVER', 'GlowLab Gentle Cleansing Water', 9, 'skincare', 'Makeup Remover', $all, ['Dehydration'], 'Water, Glycerin, Poloxamer 184'],
            ['GL-CLEANSER', 'GlowLab Soft Foam Cleanser', 11, 'skincare', 'Cleanser', $all, ['Large Pores'], 'Water, Glycerin, Coco-Betaine'],
            ['GL-TONER', 'GlowLab Calming Toner', 12, 'skincare', 'Toner', $all, ['Dehydration'], 'Water, Panthenol, Centella Asiatica Extract'],
            ['GL-SERUM', 'GlowLab Niacinamide Serum', 18, 'skincare', 'Serum', ['Oily', 'Combination', 'Normal'], ['Acne & Dark Spots', 'Large Pores'], 'Water, Niacinamide, Zinc PCA'],
            ['GL-SERUM-HA', 'GlowLab Hydrating Serum', 19, 'skincare', 'Serum', ['Dry', 'Sensitive', 'Normal'], ['Dehydration', 'Aging'], 'Water, Sodium Hyaluronate, Panthenol'],
            ['GL-CREAM', 'GlowLab Barrier Moisturizer', 16, 'skincare', 'Moisturizer', $all, ['Dehydration', 'Aging'], 'Water, Squalane, Ceramide NP'],
            ['GL-MASCARA', 'GlowLab Daily Mascara', 10, 'makeup', null, [], [], 'Water, Beeswax, Iron Oxides'],
            ['GL-LOTION', 'GlowLab Body Lotion', 13, 'bodycare', null, $all, ['Dehydration'], 'Water, Shea Butter, Glycerin'],
        ];
        foreach ($products as [$sku, $name, $price, $category, $step, $types, $concerns, $ingredients]) {
            $this->createSimple($output, $sku, $name, $price, $categories[$category], [
                'gl_routine_step' => $step ? $this->optionId('gl_routine_step', $step) : null,
                'gl_skin_type' => $this->optionIds('gl_skin_type', $types),
                'gl_skin_concern' => $this->optionIds('gl_skin_concern', $concerns),
                'gl_ingredients' => $ingredients,
            ], true);
        }

        $this->createConfigurable($output, 'GL-PERFUME', 'GlowLab Bloom Eau de Parfum', $categories['perfume'], 'gl_volume', [
            '30ml' => 25, '50ml' => 38, '100ml' => 60,
        ]);
        $this->createConfigurable($output, 'GL-LIPSTICK', 'GlowLab Velvet Lipstick', $categories['makeup'], 'gl_shade', [
            'Rose Nude' => 14, 'Coral' => 14, 'Classic Red' => 14,
        ]);
    }

    private function ensureCategory(int $parentId, string $urlKey, string $name): int
    {
        $existing = $this->categoryCollectionFactory->create()
            ->addAttributeToFilter('parent_id', $parentId)
            ->addAttributeToFilter('url_key', $urlKey)
            ->getFirstItem();
        if ($existing->getId()) {
            return (int)$existing->getId();
        }
        $category = $this->categoryFactory->create();
        $category->setName($name)
            ->setParentId($parentId)
            ->setIsActive(true)
            ->setIncludeInMenu(true)
            ->setData('is_anchor', 1)
            ->setData('url_key', $urlKey);
        return (int)$this->categoryRepository->save($category)->getId();
    }

    private function newProduct(string $sku, string $name, int $categoryId, array $attributes): Product
    {
        $product = $this->productFactory->create();
        $product->setSku($sku)
            ->setName($name)
            ->setAttributeSetId($this->setId)
            ->setStatus(Status::STATUS_ENABLED)
            ->setWebsiteIds(array_keys($this->storeManager->getWebsites()));
        $product->setData('url_key', strtolower($sku));
        $product->setData('category_ids', [$categoryId]);
        $demo = [
            'gl_brand' => 'GlowLab',
            'gl_origin' => 'Vietnam',
            'gl_expiry' => '36 months',
        ];
        foreach (array_merge($demo, $attributes) as $code => $value) {
            if ($value !== null && $value !== '') {
                $product->setData($code, $value);
            }
        }
        return $product;
    }

    private function createSimple(
        OutputInterface $output,
        string $sku,
        string $name,
        float $price,
        int $categoryId,
        array $attributes,
        bool $visible
    ): int {
        $id = (int)$this->productResource->getIdBySku($sku);
        if ($id) {
            $output->writeln("Skip $sku (already exists)");
            return $id;
        }
        $product = $this->newProduct($sku, $name, $categoryId, $attributes);
        $product->setTypeId('simple')
            ->setPrice($price)
            ->setVisibility($visible ? Visibility::VISIBILITY_BOTH : Visibility::VISIBILITY_NOT_VISIBLE);
        $product->setData('stock_data', ['use_config_manage_stock' => 1, 'qty' => 100, 'is_in_stock' => 1]);
        $saved = $this->productRepository->save($product);
        $output->writeln("Created $sku");
        return (int)$saved->getId();
    }

    private function createConfigurable(
        OutputInterface $output,
        string $sku,
        string $name,
        int $categoryId,
        string $code,
        array $variants
    ): void {
        if ($this->productResource->getIdBySku($sku)) {
            $output->writeln("Skip $sku (already exists)");
            return;
        }
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, $code);
        $childIds = [];
        $values = [];
        foreach ($variants as $label => $price) {
            $label = (string)$label;
            $optionId = $this->optionId($code, $label);
            $childSku = $sku . '-' . strtoupper(str_replace(' ', '-', $label));
            $childIds[] = $this->createSimple($output, $childSku, "$name - $label", $price, $categoryId, [$code => $optionId], false);
            $values[] = ['label' => $label, 'attribute_id' => $attribute->getId(), 'value_index' => $optionId];
        }

        $product = $this->newProduct($sku, $name, $categoryId, []);
        $product->setTypeId(Configurable::TYPE_CODE)->setVisibility(Visibility::VISIBILITY_BOTH);
        $product->setData('stock_data', ['use_config_manage_stock' => 1, 'is_in_stock' => 1]);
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
        $this->productRepository->save($product);
        $output->writeln("Created $sku");
    }

    private function optionId(string $code, string $label): int
    {
        $id = $this->eavConfig->getAttribute(Product::ENTITY, $code)->getSource()->getOptionId($label);
        if (!$id) {
            throw new LocalizedException(__('Missing option "%1" for %2', $label, $code));
        }
        return (int)$id;
    }

    private function optionIds(string $code, array $labels): string
    {
        return implode(',', array_map(fn (string $label) => $this->optionId($code, $label), $labels));
    }
}

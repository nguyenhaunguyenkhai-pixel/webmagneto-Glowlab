<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Assistant;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;

/**
 * The products the assistant may recommend, in the current store view.
 * Ingredient lists are deliberately left out: they are not verified yet.
 */
class Catalog
{
    private const LIMIT = 60;

    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly Visibility $visibility,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly ImageHelper $imageHelper
    ) {
    }

    /**
     * @return array<string, Product> keyed by SKU
     */
    public function products(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(
            ['name', 'thumbnail', 'short_description', 'gl_routine_step', 'gl_skin_type', 'gl_skin_concern']
        )
            ->addStoreFilter()
            ->addAttributeToFilter('status', Status::STATUS_ENABLED)
            ->setVisibility($this->visibility->getVisibleInSiteIds())
            ->addFinalPrice()
            ->addUrlRewrite()
            ->setOrder('entity_id', 'ASC')
            ->setPageSize(self::LIMIT);

        $products = [];
        foreach ($collection as $product) {
            if ($product->isSaleable()) {
                $products[(string)$product->getSku()] = $product;
            }
        }
        return $products;
    }

    /**
     * One line per product for the model.
     *
     * @param array<string, Product> $products
     */
    public function describe(array $products): string
    {
        $lines = [];
        foreach ($products as $sku => $product) {
            $lines[] = json_encode(array_filter([
                'sku' => $sku,
                'name' => $product->getName(),
                'step' => $this->label($product, 'gl_routine_step'),
                'skin_types' => $this->label($product, 'gl_skin_type'),
                'concerns' => $this->label($product, 'gl_skin_concern'),
                'price' => $this->price($product),
                'about' => mb_substr(trim(strip_tags((string)$product->getData('short_description'))), 0, 300),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        return implode("\n", $lines);
    }

    /**
     * What the browser shows for a recommended product: always the store's own name and price.
     */
    public function card(Product $product): array
    {
        return [
            'name' => (string)$product->getName(),
            'url' => $product->getProductUrl(),
            'price' => $this->price($product),
            'image' => $this->imageHelper->init($product, 'product_thumbnail_image')->getUrl(),
        ];
    }

    private function price(Product $product): string
    {
        $price = (float)($product->getFinalPrice() ?: $product->getMinimalPrice());
        return $this->priceCurrency->convertAndFormat($price, false);
    }

    private function label(Product $product, string $code): string
    {
        if (!$product->getData($code)) {
            return '';
        }
        $text = $product->getAttributeText($code);
        return is_array($text) ? implode(', ', $text) : (string)$text;
    }
}

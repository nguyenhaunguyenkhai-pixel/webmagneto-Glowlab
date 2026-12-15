<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Featured products shown on the home page.
 */
class Featured implements ArgumentInterface
{
    private const SKUS = ['GL-SERUM', 'GL-CREAM', 'GL-PERFUME', 'GL-LIPSTICK'];

    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly Visibility $visibility,
        private readonly Image $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    /**
     * @return Product[]
     */
    public function getProducts(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(['name', 'small_image'])
            ->addStoreFilter()
            ->addAttributeToFilter('sku', ['in' => self::SKUS])
            ->addAttributeToFilter('status', Status::STATUS_ENABLED)
            ->setVisibility($this->visibility->getVisibleInSiteIds())
            ->addFinalPrice()
            ->addUrlRewrite();

        return array_values($collection->getItems());
    }

    public function getImageUrl(Product $product): string
    {
        return $this->imageHelper->init($product, 'category_page_grid')->getUrl();
    }

    public function getPrice(Product $product): string
    {
        // For configurable products this is the lowest variant price, already in the display currency.
        return $this->priceCurrency->format(
            (float)$product->getPriceInfo()->getPrice('final_price')->getValue(),
            false
        );
    }
}

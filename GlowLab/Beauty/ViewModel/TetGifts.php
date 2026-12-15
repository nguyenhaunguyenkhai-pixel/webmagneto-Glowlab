<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Reward\Policy;
use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * The Tet gift boxes shown on the home page while Tet mode is on.
 */
class TetGifts implements ArgumentInterface
{
    private const SKUS = ['GL-TET-CLEAN', 'GL-TET-HYDRATE', 'GL-TET-MAKEUP'];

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

    /** The order value that opens the free samples or the gift, in the display currency. */
    public function getThreshold(string $group): string
    {
        return $this->priceCurrency->convertAndFormat(Policy::GROUPS[$group]['min'], false);
    }
}

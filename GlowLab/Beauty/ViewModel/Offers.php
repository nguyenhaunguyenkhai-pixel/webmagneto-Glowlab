<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Products whose Magento special price is running now and has an end date.
 */
class Offers implements ArgumentInterface
{
    private const LIMIT = 5;

    private ?array $offers = null;

    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly Visibility $visibility,
        private readonly Image $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly TimezoneInterface $timezone,
        private readonly Configurable $configurable,
        private readonly ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * @return array<int, array{name: string, url: string, image: string, price: string, old: string, percent: int, end: int}>
     */
    public function getOffers(): array
    {
        if ($this->offers !== null) {
            return $this->offers;
        }
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(['name', 'small_image', 'visibility', 'price', 'special_price', 'special_from_date', 'special_to_date'])
            ->addStoreFilter()
            ->addAttributeToFilter('special_price', ['notnull' => true])
            ->addAttributeToFilter('special_to_date', ['notnull' => true])
            ->addAttributeToFilter('status', Status::STATUS_ENABLED)
            ->addUrlRewrite();

        $zone = new \DateTimeZone($this->timezone->getConfigTimezone());
        $this->offers = [];
        /** @var Product $product */
        foreach ($collection as $product) {
            // The special price counts for the whole last day, in the store's time zone.
            $end = (new \DateTimeImmutable(substr((string)$product->getSpecialToDate(), 0, 10) . ' 23:59:59', $zone))
                ->getTimestamp();
            $regular = (float)$product->getPriceInfo()->getPrice('regular_price')->getValue();
            $final = (float)$product->getPriceInfo()->getPrice('final_price')->getValue();
            if ($end <= time() || $regular <= 0 || $final >= $regular) {
                continue;
            }
            // For a size or shade variant, show the product it belongs to (once).
            $shown = $this->shownProduct($product);
            if (!$shown) {
                continue;
            }
            $percent = (int)round((1 - $final / $regular) * 100);
            $current = $this->offers[$shown->getId()] ?? null;
            if ($current && $current['value'] <= $final) {
                continue;
            }
            $this->offers[$shown->getId()] = [
                'value' => $final,
                'name' => (string)$shown->getName(),
                'url' => $shown->getProductUrl(),
                'id' => (int)$shown->getId(),
                'image' => $this->imageHelper->init($shown, 'category_page_grid')->getUrl(),
                'price' => $this->priceCurrency->format($final, false),
                'old' => $this->priceCurrency->format($regular, false),
                'percent' => $percent,
                'end' => $end,
            ];
        }
        usort($this->offers, fn (array $a, array $b) => $b['percent'] <=> $a['percent']);
        $this->offers = array_slice($this->offers, 0, self::LIMIT);

        return $this->offers;
    }

    private function shownProduct(Product $product): ?Product
    {
        $visible = $this->visibility->getVisibleInSiteIds();
        if (in_array((int)$product->getVisibility(), $visible)) {
            return $product;
        }
        $parentIds = $this->configurable->getParentIdsByChild($product->getId());
        if (!$parentIds) {
            return null;
        }
        $parent = $this->productRepository->getById((int)reset($parentIds));

        return (int)$parent->getStatus() === Status::STATUS_ENABLED && in_array((int)$parent->getVisibility(), $visible)
            ? $parent
            : null;
    }

    /**
     * The first moment one of the listed offers stops.
     */
    public function getEnd(): int
    {
        return $this->getOffers() ? min(array_column($this->getOffers(), 'end')) : 0;
    }
}

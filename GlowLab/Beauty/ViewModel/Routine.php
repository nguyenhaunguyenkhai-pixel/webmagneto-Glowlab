<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Picks one product per routine step for the selected skin type.
 */
class Routine implements ArgumentInterface
{
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly EavConfig $eavConfig,
        private readonly RequestInterface $request,
        private readonly Visibility $visibility,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly ImageHelper $imageHelper
    ) {
    }

    public function getSkinTypes(): array
    {
        return $this->getOptions('gl_skin_type');
    }

    public function getSelectedSkinType(): int
    {
        $id = (int)$this->request->getParam('skin_type');
        return in_array($id, array_map('intval', array_column($this->getSkinTypes(), 'value')), true) ? $id : 0;
    }

    /**
     * @return array<int, array{step: string, key: string, product: Product|null}>
     */
    public function getRoutine(): array
    {
        $skinType = $this->getSelectedSkinType();
        if (!$skinType) {
            return [];
        }
        $routine = [];
        foreach ($this->getOptions('gl_routine_step') as $step) {
            $collection = $this->collectionFactory->create();
            $collection->addAttributeToSelect(['name', 'small_image', 'gl_routine_step', 'gl_how_to_use'])
                ->addStoreFilter()
                ->addAttributeToFilter('status', Status::STATUS_ENABLED)
                ->addAttributeToFilter('type_id', 'simple')
                ->addAttributeToFilter('gl_routine_step', (int)$step['value'])
                ->addAttributeToFilter('gl_skin_type', ['finset' => $skinType])
                ->setVisibility($this->visibility->getVisibleInSiteIds())
                ->addFinalPrice()
                ->addUrlRewrite()
                ->setOrder('entity_id', 'ASC');

            $match = null;
            foreach ($collection as $product) {
                if ($product->isSaleable()) {
                    $match = $product;
                    break;
                }
            }
            $routine[] = ['step' => (string)$step['label'], 'key' => $step['key'], 'product' => $match];
        }
        return $routine;
    }

    public function formatPrice(Product $product): string
    {
        return $this->priceCurrency->convertAndFormat((float)$product->getFinalPrice(), false);
    }

    public function getImageUrl(Product $product): string
    {
        return $this->imageHelper->init($product, 'category_page_grid')->getUrl();
    }

    /**
     * Options with the store view label, plus the English admin label as a key that never changes.
     */
    private function getOptions(string $code): array
    {
        $source = $this->eavConfig->getAttribute(Product::ENTITY, $code)->getSource();
        $keys = array_column($source->getAllOptions(false, true), 'label', 'value');
        return array_map(
            fn (array $option): array => $option + ['key' => (string)($keys[$option['value']] ?? '')],
            $source->getAllOptions(false)
        );
    }
}

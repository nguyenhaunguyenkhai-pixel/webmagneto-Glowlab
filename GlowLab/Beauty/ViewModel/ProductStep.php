<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Helper\Data as CatalogHelper;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Position of the current product in the daily routine.
 */
class ProductStep implements ArgumentInterface
{
    public function __construct(
        private readonly CatalogHelper $catalogHelper,
        private readonly EavConfig $eavConfig
    ) {
    }

    /**
     * @return array{number: int, label: string}|null
     */
    public function getStep(): ?array
    {
        $product = $this->catalogHelper->getProduct();
        $value = $product ? (int)$product->getData('gl_routine_step') : 0;
        if (!$value) {
            return null;
        }
        $options = $this->eavConfig->getAttribute(Product::ENTITY, 'gl_routine_step')->getSource()->getAllOptions(false);
        foreach (array_values($options) as $index => $option) {
            if ((int)$option['value'] === $value) {
                return ['number' => $index + 1, 'label' => (string)$option['label']];
            }
        }
        return null;
    }
}

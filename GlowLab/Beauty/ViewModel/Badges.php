<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Helper\Data as CatalogHelper;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Badges implements ArgumentInterface
{
    public function __construct(private readonly CatalogHelper $catalogHelper)
    {
    }

    /**
     * @return string[]
     */
    public function getBadges(): array
    {
        $product = $this->catalogHelper->getProduct();
        if (!$product || !$product->getData('gl_certifications')) {
            return [];
        }
        $labels = $product->getAttributeText('gl_certifications');
        return array_filter(array_map('strval', (array)$labels));
    }
}

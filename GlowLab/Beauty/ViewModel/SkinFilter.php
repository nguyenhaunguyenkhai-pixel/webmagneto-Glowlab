<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Model\Layer\Resolver;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Skin type and concern form on the skin care and body care pages. It submits the layered navigation filters.
 */
class SkinFilter implements ArgumentInterface
{
    private const CATEGORIES = ['skincare', 'bodycare'];

    public function __construct(
        private readonly Resolver $layerResolver,
        private readonly Config $eavConfig,
        private readonly RequestInterface $request
    ) {
    }

    public function getCategoryUrl(): ?string
    {
        $category = $this->layerResolver->get()->getCurrentCategory();
        return $category && in_array($category->getUrlKey(), self::CATEGORIES, true) ? $category->getUrl() : null;
    }

    /** @return array<string, array{label: string, selected: int, options: array}> */
    public function getFields(): array
    {
        $fields = [];
        foreach (['gl_skin_type', 'gl_skin_concern'] as $code) {
            $attribute = $this->eavConfig->getAttribute(Product::ENTITY, $code);
            $fields[$code] = [
                'label' => (string)$attribute->getStoreLabel(),
                'selected' => (int)$this->request->getParam($code),
                'options' => $attribute->getSource()->getAllOptions(false),
            ];
        }
        return $fields;
    }
}

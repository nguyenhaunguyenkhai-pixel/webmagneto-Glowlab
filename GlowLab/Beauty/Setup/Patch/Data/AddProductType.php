<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Product type attribute, and ingredients and directions move out of the table into their own tabs.
 */
class AddProductType implements DataPatchInterface
{
    public const OPTIONS = [
        'Makeup Remover', 'Cleanser', 'Toner', 'Serum', 'Moisturizer',
        'Mascara', 'Lipstick', 'Blush', 'Body Lotion', 'Perfume', 'Gift Set',
    ];

    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly EavSetupFactory $eavSetupFactory
    ) {
    }

    public function apply(): self
    {
        $eav = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $entity = Product::ENTITY;
        $setId = $eav->getAttributeSetId($entity, AddCosmeticAttributes::SET_NAME);
        if (!$eav->getAttributeId($entity, 'gl_product_type')) {
            $eav->addAttribute($entity, 'gl_product_type', [
                'label' => 'Product Type',
                'type' => 'int',
                'input' => 'select',
                'source' => Table::class,
                'option' => ['values' => self::OPTIONS],
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'required' => false,
                'user_defined' => true,
                'visible' => true,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'filterable' => 1,
                'filterable_in_search' => true,
                'searchable' => true,
            ]);
        }
        $eav->addAttributeToSet($entity, $setId, $eav->getDefaultAttributeGroupId($entity, $setId), 'gl_product_type');
        foreach (['gl_ingredients', 'gl_how_to_use'] as $code) {
            $eav->updateAttribute($entity, $code, 'is_visible_on_front', 0);
        }
        return $this;
    }

    public static function getDependencies(): array
    {
        return [AddDetailAttributes::class];
    }

    public function getAliases(): array
    {
        return [];
    }
}

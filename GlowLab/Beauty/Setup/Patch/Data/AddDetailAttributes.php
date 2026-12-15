<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Texture, size and directions, editable per store view.
 */
class AddDetailAttributes implements DataPatchInterface
{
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
        $definitions = [
            'gl_texture' => ['Texture', 'varchar', 'text'],
            'gl_size' => ['Size', 'varchar', 'text'],
            'gl_how_to_use' => ['How to Use', 'text', 'textarea'],
        ];
        foreach ($definitions as $code => [$label, $type, $input]) {
            if (!$eav->getAttributeId($entity, $code)) {
                $eav->addAttribute($entity, $code, [
                    'label' => $label,
                    'type' => $type,
                    'input' => $input,
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'required' => false,
                    'user_defined' => true,
                    'visible' => true,
                    'visible_on_front' => true,
                ]);
            }
            $eav->addAttributeToSet($entity, $setId, $eav->getDefaultAttributeGroupId($entity, $setId), $code);
        }
        return $this;
    }

    public static function getDependencies(): array
    {
        return [AddCosmeticAttributes::class];
    }

    public function getAliases(): array
    {
        return [];
    }
}

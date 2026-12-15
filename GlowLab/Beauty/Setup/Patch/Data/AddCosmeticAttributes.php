<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\SetFactory;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Creates the cosmetic attributes and the "GlowLab Cosmetics" attribute set.
 */
class AddCosmeticAttributes implements DataPatchInterface
{
    public const SET_NAME = 'GlowLab Cosmetics';

    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly EavSetupFactory $eavSetupFactory,
        private readonly SetFactory $setFactory
    ) {
    }

    public function apply(): self
    {
        $eav = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $entity = Product::ENTITY;
        $entityTypeId = (int)$eav->getEntityTypeId($entity);

        $setId = $eav->getAttributeSet($entity, self::SET_NAME, 'attribute_set_id');
        if (!$setId) {
            $set = $this->setFactory->create();
            $set->setData(['attribute_set_name' => self::SET_NAME, 'entity_type_id' => $entityTypeId, 'sort_order' => 200]);
            $set->validate();
            $set->save();
            $set->initFromSkeleton($eav->getDefaultAttributeSetId($entity));
            $set->save();
            $setId = $set->getId();
        }

        foreach ($this->getDefinitions() as $code => $definition) {
            if (!$eav->getAttributeId($entity, $code)) {
                $eav->addAttribute($entity, $code, $definition + [
                    'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                    'required' => false,
                    'user_defined' => true,
                    'visible' => true,
                    'used_in_product_listing' => true,
                ]);
            }
            $eav->addAttributeToSet($entity, $setId, $eav->getDefaultAttributeGroupId($entity, $setId), $code);
        }

        return $this;
    }

    private function getDefinitions(): array
    {
        return [
            'gl_skin_type' => $this->multiselect('Skin Type', ['Oily', 'Dry', 'Sensitive', 'Combination', 'Normal']),
            'gl_skin_concern' => $this->multiselect('Skin Concern', ['Acne & Dark Spots', 'Aging', 'Large Pores', 'Dehydration']),
            'gl_certifications' => $this->multiselect(
                'Certifications',
                ['Vegan', 'Cruelty-free', 'Organic', 'Paraben-free', 'Dermatologically Tested']
            ),
            'gl_routine_step' => $this->select('Routine Step', ['Makeup Remover', 'Cleanser', 'Toner', 'Serum', 'Moisturizer'], false),
            'gl_volume' => $this->select('Volume', ['30ml', '50ml', '100ml'], true),
            'gl_shade' => $this->select('Shade', ['Rose Nude', 'Coral', 'Classic Red'], true),
            'gl_brand' => $this->text('Brand', 'varchar', 'text'),
            'gl_origin' => $this->text('Country of Origin', 'varchar', 'text'),
            'gl_expiry' => $this->text('Shelf Life', 'varchar', 'text'),
            'gl_ingredients' => $this->text('Ingredients', 'text', 'textarea'),
        ];
    }

    private function multiselect(string $label, array $values): array
    {
        return [
            'label' => $label,
            'type' => 'text',
            'input' => 'multiselect',
            'backend' => ArrayBackend::class,
            'source' => Table::class,
            'option' => ['values' => $values],
            'filterable' => 1,
            'filterable_in_search' => true,
            'searchable' => true,
            'visible_on_front' => true,
        ];
    }

    private function select(string $label, array $values, bool $filterable): array
    {
        return [
            'label' => $label,
            'type' => 'int',
            'input' => 'select',
            'source' => Table::class,
            'option' => ['values' => $values],
            'filterable' => $filterable ? 1 : 0,
            'visible_on_front' => false,
        ];
    }

    private function text(string $label, string $type, string $input): array
    {
        return [
            'label' => $label,
            'type' => $type,
            'input' => $input,
            'visible_on_front' => true,
        ];
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}

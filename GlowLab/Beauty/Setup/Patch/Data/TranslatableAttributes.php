<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Origin and shelf life differ per language, so they become store view values.
 */
class TranslatableAttributes implements DataPatchInterface
{
    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly EavSetupFactory $eavSetupFactory
    ) {
    }

    public function apply(): self
    {
        $eav = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        foreach (['gl_origin', 'gl_expiry'] as $code) {
            $eav->updateAttribute(Product::ENTITY, $code, 'is_global', ScopedAttributeInterface::SCOPE_STORE);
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

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Second picture of a product card, shown while the pointer rests on the card.
 * It is the close-up "_view2" gallery picture attached by glowlab:images.
 */
class HoverImage implements ArgumentInterface
{
    /** @var array<int, string>|null */
    private ?array $files = null;

    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly Image $imageHelper
    ) {
    }

    public function getUrl(Product $product): string
    {
        $file = $this->files()[(int)$product->getId()] ?? '';
        if ($file === '') {
            return '';
        }
        return $this->imageHelper->init($product, 'category_page_grid')->setImageFile($file)->getUrl();
    }

    /**
     * One query for every product: entity id => gallery file of its close-up picture.
     *
     * @return array<int, string>
     */
    private function files(): array
    {
        if ($this->files === null) {
            $db = $this->resource->getConnection();
            $select = $db->select()
                ->from(['g' => $this->resource->getTableName('catalog_product_entity_media_gallery')], ['value'])
                ->join(
                    ['l' => $this->resource->getTableName('catalog_product_entity_media_gallery_value_to_entity')],
                    'l.value_id = g.value_id',
                    ['entity_id']
                )
                ->where('g.value LIKE ?', '%\_view2%.jpg')
                ->where('g.disabled = 0');
            $this->files = [];
            foreach ($db->fetchAll($select) as $row) {
                $this->files[(int)$row['entity_id']] = (string)$row['value'];
            }
        }
        return $this->files;
    }
}

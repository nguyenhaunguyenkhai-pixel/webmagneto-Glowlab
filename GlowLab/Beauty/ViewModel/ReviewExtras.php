<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Skin type, photo and "bought it" mark of a review.
 */
class ReviewExtras implements ArgumentInterface
{
    private ?array $options = null;
    private array $rows = [];

    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly EavConfig $eavConfig,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /** @return array{skin: string, photo: string, verified: bool} */
    public function get(int $reviewId): array
    {
        if (!isset($this->rows[$reviewId])) {
            $db = $this->resource->getConnection();
            $row = $db->fetchRow(
                $db->select()->from($this->resource->getTableName('glowlab_review_extra'))->where('review_id = ?', $reviewId)
            ) ?: [];
            $skin = (string)($row['skin_type'] ?? '');
            $this->rows[$reviewId] = [
                'skin' => $skin !== '' ? ($this->skinOptions()[(int)$skin] ?? '') : '',
                'photo' => !empty($row['photo']) ? $this->photoUrl((string)$row['photo']) : '',
                'verified' => !empty($row['verified']),
            ];
        }
        return $this->rows[$reviewId];
    }

    /** @return array<int, string> option id => label in the current language */
    public function skinOptions(): array
    {
        if ($this->options === null) {
            $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'gl_skin_type');
            $attribute->setStoreId((int)$this->storeManager->getStore()->getId());
            $this->options = [];
            foreach ($attribute->getSource()->getAllOptions(false) as $option) {
                $this->options[(int)$option['value']] = (string)$option['label'];
            }
        }
        return $this->options;
    }

    private function photoUrl(string $file): string
    {
        return $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . 'glowlab/review/' . $file;
    }
}

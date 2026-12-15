<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Review\Model\ResourceModel\Review\Summary\CollectionFactory;
use Magento\Review\Model\Review;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Average of the approved reviews of one product, for cards that Magento does not render itself.
 */
class Stars implements ArgumentInterface
{
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /** @return array{stars: int, count: int} */
    public function get(int $productId): array
    {
        $collection = $this->collectionFactory->create();
        $entity = $collection->getResource()->getTable('review_entity');
        $collection->getSelect()->join(
            ['entity' => $entity],
            'entity.entity_id = main_table.entity_type AND entity.entity_code = '
            . $collection->getConnection()->quote(Review::ENTITY_PRODUCT_CODE),
            []
        );
        $summary = $collection->addFieldToFilter('main_table.entity_pk_value', $productId)
            ->addStoreFilter((int)$this->storeManager->getStore()->getId())
            ->getFirstItem();
        return [
            'stars' => (int)round((int)$summary->getRatingSummary() / 20),
            'count' => (int)$summary->getReviewsCount(),
        ];
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Review\Model\ResourceModel\Review\CollectionFactory as ReviewCollectionFactory;
use Magento\Review\Model\Review;
use Magento\Review\Model\ReviewFactory;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Approved reviews of every product on sale, newest first.
 */
class ReviewsPage implements ArgumentInterface
{
    private const PER_PAGE = 10;

    private ?array $data = null;

    public function __construct(
        private readonly ReviewCollectionFactory $reviewCollectionFactory,
        private readonly ReviewFactory $reviewFactory,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly Visibility $visibility,
        private readonly StoreManagerInterface $storeManager,
        private readonly RequestInterface $request
    ) {
    }

    /**
     * @return array{reviews: array, products: array, page: int, pages: int}
     */
    public function getData(): array
    {
        if ($this->data !== null) {
            return $this->data;
        }
        $storeId = (int)$this->storeManager->getStore()->getId();
        $products = $this->productCollectionFactory->create()
            ->setStoreId($storeId)
            ->addStoreFilter($storeId)
            ->addAttributeToSelect('name')
            ->addAttributeToFilter('status', Status::STATUS_ENABLED)
            ->setVisibility($this->visibility->getVisibleInSiteIds())
            ->addUrlRewrite();
        $byId = [];
        foreach ($products as $product) {
            $byId[(int)$product->getId()] = $product;
        }
        $this->data = ['reviews' => [], 'products' => $byId, 'page' => 1, 'pages' => 1];
        if (!$byId) {
            return $this->data;
        }

        $reviews = $this->reviewCollectionFactory->create()
            ->addStoreFilter($storeId)
            ->addStatusFilter(Review::STATUS_APPROVED)
            ->addFieldToFilter(
                'main_table.entity_id',
                $this->reviewFactory->create()->getEntityIdByCode(Review::ENTITY_PRODUCT_CODE)
            )
            ->addFieldToFilter('main_table.entity_pk_value', ['in' => array_keys($byId)])
            ->setDateOrder()
            ->setPageSize(self::PER_PAGE);
        $skin = (int)$this->request->getParam('skin');
        if ($skin) {
            $reviews->getSelect()->join(
                ['extra' => $reviews->getResource()->getTable('glowlab_review_extra')],
                'extra.review_id = main_table.review_id',
                []
            )->where('extra.skin_type = ?', (string)$skin);
        }
        $pages = max(1, (int)$reviews->getLastPageNumber());
        $page = min($pages, max(1, (int)$this->request->getParam('p', 1)));
        $reviews->setCurPage($page);
        $reviews->load()->addRateVotes();

        $this->data = ['reviews' => array_values($reviews->getItems()), 'products' => $byId, 'page' => $page, 'pages' => $pages];
        return $this->data;
    }
}

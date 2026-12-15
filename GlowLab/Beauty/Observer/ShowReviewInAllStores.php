<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * A new review is shown in every language, in the words its author used. Admin edits are left alone.
 */
class ShowReviewInAllStores implements ObserverInterface
{
    public function __construct(private readonly StoreManagerInterface $storeManager)
    {
    }

    public function execute(Observer $observer): void
    {
        $review = $observer->getEvent()->getObject();
        if ($review && !$review->getId()) {
            $review->setStores(array_keys($this->storeManager->getStores(true)));
        }
    }
}

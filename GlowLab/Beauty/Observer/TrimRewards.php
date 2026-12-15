<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Reward\Cart;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Api\CartRepositoryInterface;

/**
 * After any cart change, free items that no longer qualify leave the cart.
 */
class TrimRewards implements ObserverInterface
{
    public function __construct(
        private readonly Cart $rewards,
        private readonly CartRepositoryInterface $quoteRepository
    ) {
    }

    public function execute(Observer $observer): void
    {
        $quote = $observer->getEvent()->getCart()->getQuote();
        if ($this->rewards->trim($quote)) {
            $quote->setTotalsCollectedFlag(false)->collectTotals();
            $this->quoteRepository->save($quote);
        }
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Reward\Cart;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Last check before an order is placed, for carts changed through the API.
 */
class CheckRewards implements ObserverInterface
{
    public function __construct(private readonly Cart $rewards)
    {
    }

    public function execute(Observer $observer): void
    {
        if (!$this->rewards->isValid($observer->getEvent()->getQuote())) {
            throw new LocalizedException(__('Free items no longer qualify. Please review your cart.'));
        }
    }
}

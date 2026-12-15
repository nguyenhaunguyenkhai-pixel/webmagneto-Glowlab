<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use GlowLab\Beauty\Model\Reward\Cart;
use GlowLab\Beauty\Model\Reward\Policy;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Model\Quote\Address;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Rule\Action\Discount\CartFixed;
use Magento\SalesRule\Model\Rule\Action\Discount\Data;
use Magento\SalesRule\Model\Utility;

/**
 * Lets the 3,000,000 VND discount rule run only for carts that reached it and did not take the gift.
 */
class MilestoneDiscount
{
    public function __construct(
        private readonly Cart $rewards,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    public function afterCanProcessRule(Utility $subject, bool $result, Rule $rule, Address $address): bool
    {
        if (!$result || $rule->getName() !== Policy::DISCOUNT_RULE) {
            return $result;
        }
        $quote = $address->getQuote();
        if (!Policy::bigDiscount($this->rewards->paidSubtotal($quote), $this->rewards->rewards($quote))) {
            return false;
        }
        return true;
    }

    /**
     * Magento converts the base amount after rounding it to cents, which shows 300,083 VND.
     * Scale the shown amount back so the customer sees exactly 300,000.
     */
    public function afterCalculate(CartFixed $subject, Data $result, Rule $rule): Data
    {
        if ($rule->getName() !== Policy::DISCOUNT_RULE || $result->getBaseAmount() <= 0) {
            return $result;
        }
        $shown = $result->getBaseAmount() * $this->priceCurrency->convert(Policy::BIG_DISCOUNT)
            / round(Policy::BIG_DISCOUNT, 2);
        $result->setAmount(round($shown, 2));
        $result->setOriginalAmount(round($shown, 2));
        return $result;
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Reward;

use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Model\Quote;

/**
 * Words and numbers for the "spend more" bar, shared by the cart page and the mini cart.
 */
class Progress
{
    public function __construct(
        private readonly Cart $rewards,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    /** @return array{message: string, percent: int, done: bool, marks: array}|null null for an empty cart */
    public function forQuote(Quote $quote): ?array
    {
        $paid = $this->rewards->paidSubtotal($quote);
        if ($paid <= 0) {
            return null;
        }
        $min = Policy::GROUPS['big']['min'];
        $off = $this->priceCurrency->convertAndFormat(Policy::BIG_DISCOUNT, false);
        if (Policy::allowed('big', $paid) === 0) {
            $message = __(
                'Spend %1 more to get %2 off or a free sunscreen.',
                $this->priceCurrency->convertAndFormat($min - $paid, false),
                $off
            );
        } elseif (Policy::bigDiscount($paid, $this->rewards->rewards($quote))) {
            $message = __('Congratulations! %1 off is applied to your order.', $off);
        } else {
            $message = __('Congratulations! Your free sunscreen is in the cart.');
        }
        $labels = ['sample' => __('Samples'), 'gift' => __('Mini gift'), 'big' => __('Big reward')];
        $marks = [];
        foreach (Policy::GROUPS as $group => $rule) {
            $marks[] = ['label' => (string)$labels[$group], 'done' => Policy::allowed($group, $paid) > 0];
        }
        return [
            'message' => (string)$message,
            'percent' => Policy::barPercent($paid),
            'done' => Policy::allowed('big', $paid) > 0,
            'marks' => $marks,
        ];
    }
}

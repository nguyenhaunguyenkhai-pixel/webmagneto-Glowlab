<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Reward;

use Magento\Quote\Model\Quote;

/**
 * Reads the free items of a quote and removes the ones it no longer qualifies for.
 */
class Cart
{
    public function paidSubtotal(Quote $quote): float
    {
        $total = 0.0;
        foreach ($quote->getAllVisibleItems() as $item) {
            if (Policy::groupOf((string)$item->getSku()) === null) {
                $total += (float)$item->getBaseRowTotal();
            }
        }
        return $total;
    }

    /** @return array<int, string> item id => SKU */
    public function rewards(Quote $quote): array
    {
        $rewards = [];
        foreach ($quote->getAllVisibleItems() as $item) {
            if (Policy::groupOf((string)$item->getSku()) !== null) {
                $rewards[(int)$item->getId()] = (string)$item->getSku();
            }
        }
        return $rewards;
    }

    public function isValid(Quote $quote): bool
    {
        foreach ($quote->getAllVisibleItems() as $item) {
            if (Policy::groupOf((string)$item->getSku()) !== null && (float)$item->getQty() > 1) {
                return false;
            }
        }
        return !Policy::excess($this->rewards($quote), $this->paidSubtotal($quote));
    }

    /** Returns true when the quote was changed and needs its totals collected again. */
    public function trim(Quote $quote): bool
    {
        $changed = false;
        foreach (Policy::excess($this->rewards($quote), $this->paidSubtotal($quote)) as $itemId) {
            $quote->removeItem($itemId);
            $changed = true;
        }
        foreach ($quote->getAllVisibleItems() as $item) {
            if (Policy::groupOf((string)$item->getSku()) !== null && (float)$item->getQty() > 1) {
                $item->setQty(1);
                $changed = true;
            }
        }
        return $changed;
    }
}

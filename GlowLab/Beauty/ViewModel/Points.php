<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Points\Ledger;
use GlowLab\Beauty\Model\Points\Policy;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Numbers shown on the reward points page.
 */
class Points implements ArgumentInterface
{
    public function __construct(private readonly Session $session, private readonly Ledger $ledger)
    {
    }

    /** @return array{balance: int, lifetime: int, tier: string, next: array|null, can_redeem: bool, history: array} */
    public function get(): array
    {
        $id = (int)$this->session->getCustomerId();
        $lifetime = $this->ledger->lifetime($id);
        $balance = $this->ledger->balance($id);
        return [
            'balance' => $balance,
            'lifetime' => $lifetime,
            'tier' => Policy::tier($lifetime),
            'next' => Policy::next($lifetime),
            'can_redeem' => Policy::canRedeem($balance),
            'history' => $this->ledger->history($id),
        ];
    }
}

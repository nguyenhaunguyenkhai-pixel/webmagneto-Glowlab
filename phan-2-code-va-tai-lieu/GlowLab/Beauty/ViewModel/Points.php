<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Points\Daily;
use GlowLab\Beauty\Model\Points\Ledger;
use GlowLab\Beauty\Model\Points\Policy;
use GlowLab\Beauty\Model\Points\Referral;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Numbers shown on the reward points page: balance, tier, daily games, invite link and history.
 */
class Points implements ArgumentInterface
{
    public function __construct(
        private readonly Session $session,
        private readonly Ledger $ledger,
        private readonly Daily $daily,
        private readonly Referral $referral,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /** @return array<string, mixed> */
    public function get(): array
    {
        $id = (int)$this->session->getCustomerId();
        $lifetime = $this->ledger->lifetime($id);
        $balance = $this->ledger->balance($id);
        $stats = $this->referral->stats($id);
        return [
            'balance' => $balance,
            'lifetime' => $lifetime,
            'tier' => Policy::tier($lifetime),
            'next' => Policy::next($lifetime),
            'can_redeem' => Policy::canRedeem($balance),
            'history' => $this->ledger->history($id, 30),
            'daily' => $this->daily->status($id),
            'wheel' => Policy::WHEEL,
            'invite' => [
                'code' => Policy::inviteCode($id),
                'link' => $this->referral->link($id, $this->storeManager->getStore()->getBaseUrl()),
                'friends' => $stats['friends'],
                'points' => $stats['points'],
            ],
        ];
    }
}

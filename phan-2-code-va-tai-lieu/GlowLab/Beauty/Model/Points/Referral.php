<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Points;

use Magento\Framework\App\ResourceConnection;

/**
 * Invite a friend: when the friend creates an account, the inviter gets points and the friend gets a welcome bonus.
 */
class Referral
{
    public function __construct(
        private readonly Ledger $ledger,
        private readonly ResourceConnection $resource
    ) {
    }

    public function link(int $customerId, string $baseUrl): string
    {
        return rtrim($baseUrl, '/') . '/?ref=' . Policy::inviteCode($customerId);
    }

    /** @return array{friends: int, points: int} */
    public function stats(int $customerId): array
    {
        $friends = $this->ledger->reasons($customerId, 'referral:', 200);
        return ['friends' => count($friends), 'points' => count($friends) * Policy::REFERRER_BONUS];
    }

    /**
     * Pays both sides once. Returns false for an unknown code, a self-invite, or a full quota.
     */
    public function reward(string $code, int $newCustomerId): bool
    {
        $referrerId = Policy::decodeInvite($code);
        if ($referrerId <= 0 || $referrerId === $newCustomerId || !$this->customerExists($referrerId)) {
            return false;
        }
        if (count($this->ledger->reasons($referrerId, 'referral:', Policy::MAX_REFERRALS + 1)) >= Policy::MAX_REFERRALS) {
            return false;
        }
        // The new customer's id is in the reason, so a friend can be counted only once.
        if (!$this->ledger->add($referrerId, Policy::REFERRER_BONUS, 'referral:' . $newCustomerId, null, (string)$newCustomerId)) {
            return false;
        }
        $this->ledger->add($newCustomerId, Policy::WELCOME_BONUS, 'welcome:' . $newCustomerId, null, Policy::inviteCode($referrerId));
        return true;
    }

    private function customerExists(int $id): bool
    {
        $db = $this->resource->getConnection();
        return (bool)$db->fetchOne(
            $db->select()->from($this->resource->getTableName('customer_entity'), 'entity_id')->where('entity_id = ?', $id)
        );
    }
}

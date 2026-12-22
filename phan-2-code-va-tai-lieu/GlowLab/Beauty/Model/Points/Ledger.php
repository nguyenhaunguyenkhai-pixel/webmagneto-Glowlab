<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Points;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\DuplicateException;

/**
 * Reads and writes the points ledger. A reason is written once, so a repeated event cannot count twice.
 */
class Ledger
{
    public function __construct(private readonly ResourceConnection $resource)
    {
    }

    public function balance(int $customerId): int
    {
        return (int)$this->scalar('SUM(points)', $customerId);
    }

    /** Points earned over time; spending does not lower the tier. */
    public function lifetime(int $customerId): int
    {
        return max(0, (int)$this->scalar('SUM(IF(reason LIKE \'redeem:%\', 0, points))', $customerId));
    }

    /** @return array<int, array<string, mixed>> */
    public function history(int $customerId, int $limit = 20): array
    {
        $db = $this->resource->getConnection();
        return $db->fetchAll(
            $db->select()->from($this->table())->where('customer_id = ?', $customerId)
                ->order('entity_id DESC')->limit($limit)
        );
    }

    /** @return string[] reasons that start with a prefix, newest first */
    public function reasons(int $customerId, string $prefix, int $limit = 40): array
    {
        $db = $this->resource->getConnection();
        return $db->fetchCol(
            $db->select()->from($this->table(), 'reason')->where('customer_id = ?', $customerId)
                ->where('reason LIKE ?', addcslashes($prefix, '%_') . '%')->order('entity_id DESC')->limit($limit)
        );
    }

    public function has(string $reason): bool
    {
        $db = $this->resource->getConnection();
        return (bool)$db->fetchOne($db->select()->from($this->table(), 'entity_id')->where('reason = ?', $reason));
    }

    /** @return bool false when the reason was already recorded */
    public function add(int $customerId, int $points, string $reason, ?int $orderId = null, ?string $note = null): bool
    {
        if ($points === 0) {
            return false;
        }
        try {
            $this->resource->getConnection()->insert($this->table(), [
                'customer_id' => $customerId,
                'points' => $points,
                'reason' => $reason,
                'order_id' => $orderId,
                'note' => $note,
            ]);
        } catch (DuplicateException $e) {
            return false;
        }
        return true;
    }

    private function scalar(string $expression, int $customerId): mixed
    {
        $db = $this->resource->getConnection();
        return $db->fetchOne(
            $db->select()->from($this->table(), new \Zend_Db_Expr($expression))->where('customer_id = ?', $customerId)
        );
    }

    private function table(): string
    {
        return $this->resource->getTableName('glowlab_points');
    }
}

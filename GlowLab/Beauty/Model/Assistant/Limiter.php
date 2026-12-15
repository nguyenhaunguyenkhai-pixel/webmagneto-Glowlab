<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Assistant;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;

/**
 * Caps paid calls: per visitor per hour and for the whole site per 24 hours.
 * Kept in the database so that flushing the cache does not reset the count.
 */
class Limiter
{
    private const TABLE = 'glowlab_assistant_usage';

    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly RemoteAddress $remoteAddress,
        private readonly EncryptorInterface $encryptor,
        private readonly Settings $settings
    ) {
    }

    /**
     * Records one call and returns false (recording nothing) when it would pass a limit.
     */
    public function take(): bool
    {
        $db = $this->resource->getConnection();
        $table = $this->resource->getTableName(self::TABLE);
        $db->delete($table, 'created_at < UTC_TIMESTAMP() - INTERVAL 2 DAY');
        // Only a keyed hash of the address is stored.
        $visitor = $this->encryptor->hash((string)$this->remoteAddress->getRemoteAddress());
        // Insert first, then count, so that simultaneous requests cannot all slip under a limit.
        $db->insert($table, ['visitor' => $visitor, 'created_at' => gmdate('Y-m-d H:i:s')]);
        $id = (int)$db->lastInsertId($table);

        $mine = (int)$db->fetchOne(
            $db->select()->from($table, 'COUNT(*)')
                ->where('visitor = ?', $visitor)
                ->where('created_at > UTC_TIMESTAMP() - INTERVAL 1 HOUR')
        );
        $all = (int)$db->fetchOne(
            $db->select()->from($table, 'COUNT(*)')->where('created_at > UTC_TIMESTAMP() - INTERVAL 1 DAY')
        );
        if ($mine > $this->settings->perVisitorHour() || $all > $this->settings->perDay()) {
            $db->delete($table, ['usage_id = ?' => $id]);
            return false;
        }
        return true;
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Sql\Expression;
use Magento\Review\Model\Review;

/**
 * Storage for replies under product reviews.
 */
class Replies
{
    public const PENDING = 0;
    public const APPROVED = 1;
    public const HIDDEN = 2;
    public const MAX_LENGTH = 1000;

    public function __construct(private readonly ResourceConnection $resource)
    {
    }

    /**
     * Trimmed text, or null when it is empty or too long.
     */
    public function clean(string $content): ?string
    {
        $content = trim(str_replace(["\r\n", "\r"], "\n", $content));
        $length = mb_strlen($content);
        return $length >= 1 && $length <= self::MAX_LENGTH ? $content : null;
    }

    public function add(int $reviewId, ?int $customerId, string $author, string $content, bool $isStore): void
    {
        $this->resource->getConnection()->insert($this->table(), [
            'review_id' => $reviewId,
            'customer_id' => $customerId,
            'author_name' => $author,
            'content' => $content,
            'is_store' => (int)$isStore,
            // The store's own words need no moderation.
            'status' => $isStore ? self::APPROVED : self::PENDING,
        ]);
    }

    public function setStatus(int $replyId, int $status): void
    {
        $this->resource->getConnection()->update($this->table(), ['status' => $status], ['reply_id = ?' => $replyId]);
    }

    public function getApproved(int $reviewId): array
    {
        $db = $this->resource->getConnection();
        return $db->fetchAll($db->select()
            ->from($this->table())
            ->where('review_id = ?', $reviewId)
            ->where('status = ?', self::APPROVED)
            ->order(['created_at ASC', 'reply_id ASC']));
    }

    /**
     * Is this an approved review that visitors of the store view can see?
     */
    public function isOpen(int $reviewId, int $storeId): bool
    {
        $db = $this->resource->getConnection();
        return (bool)$db->fetchOne($db->select()
            ->from(['r' => $this->resource->getTableName('review')], 'review_id')
            ->join(['s' => $this->resource->getTableName('review_store')], 's.review_id = r.review_id', [])
            ->where('r.review_id = ?', $reviewId)
            ->where('r.status_id = ?', Review::STATUS_APPROVED)
            ->where('s.store_id = ?', $storeId));
    }

    /**
     * Newest replies for the admin list, pending ones first.
     */
    public function getForAdmin(int $limit = 100): array
    {
        $db = $this->resource->getConnection();
        return $db->fetchAll($db->select()
            ->from(['p' => $this->table()])
            ->join(['d' => $this->resource->getTableName('review_detail')], 'd.review_id = p.review_id', ['title'])
            ->order([new Expression('p.status = ' . self::PENDING . ' DESC'), 'p.reply_id DESC'])
            ->limit($limit));
    }

    /**
     * Newest approved reviews, so the store can answer them.
     */
    public function getReviewsForAdmin(int $limit = 20): array
    {
        $db = $this->resource->getConnection();
        return $db->fetchAll($db->select()
            ->from(['r' => $this->resource->getTableName('review')], ['review_id'])
            ->join(['d' => $this->resource->getTableName('review_detail')], 'd.review_id = r.review_id', ['title', 'detail', 'nickname'])
            ->where('r.status_id = ?', Review::STATUS_APPROVED)
            ->order('r.review_id DESC')
            ->limit($limit));
    }

    public function reviewExists(int $reviewId): bool
    {
        $db = $this->resource->getConnection();
        return (bool)$db->fetchOne($db->select()
            ->from($this->resource->getTableName('review'), 'review_id')
            ->where('review_id = ?', $reviewId));
    }

    private function table(): string
    {
        return $this->resource->getTableName('glowlab_review_reply');
    }
}

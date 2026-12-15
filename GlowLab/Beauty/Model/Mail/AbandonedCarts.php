<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Mail;

use GlowLab\Beauty\Console\Command\CourseworkCommand;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Escaper;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Emails people whose cart sat untouched for a day. Only carts with an email address, once each.
 */
class AbandonedCarts
{
    public const AFTER_HOURS = 24;
    public const GIVE_UP_DAYS = 7;
    public const PERCENT = 5;

    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly Sender $sender,
        private readonly StoreManagerInterface $storeManager,
        private readonly Escaper $escaper
    ) {
    }

    /** @return int emails sent */
    public function run(bool $everything = false): int
    {
        $db = $this->resource->getConnection();
        $mail = $this->resource->getTableName('glowlab_cart_mail');
        $quote = $this->resource->getTableName('quote');
        $select = $db->select()->from(['q' => $quote])
            ->joinLeft(['m' => $mail], 'm.quote_id = q.entity_id', [])
            ->where('q.is_active = 1')->where('q.items_count > 0')->where('q.customer_email IS NOT NULL')
            ->where('q.customer_email <> ?', '')->where('m.quote_id IS NULL');
        if (!$everything) {
            $select->where('q.updated_at <= ?', gmdate('Y-m-d H:i:s', time() - self::AFTER_HOURS * 3600))
                ->where('q.updated_at >= ?', gmdate('Y-m-d H:i:s', time() - self::GIVE_UP_DAYS * 86400));
        }
        $sent = 0;
        foreach ($db->fetchAll($select) as $row) {
            $items = [];
            foreach ($db->fetchAll(
                $db->select()->from($this->resource->getTableName('quote_item'), ['name', 'qty'])
                    ->where('quote_id = ?', $row['entity_id'])->where('parent_item_id IS NULL')
            ) as $item) {
                $items[] = '<li>' . $this->escaper->escapeHtml($item['name']) . ' × ' . (int)$item['qty'] . '</li>';
            }
            $storeId = (int)$row['store_id'];
            $name = trim($row['customer_firstname'] . ' ' . $row['customer_lastname']) ?: $row['customer_email'];
            $db->insertOnDuplicate($mail, ['quote_id' => $row['entity_id']], ['quote_id']);
            $this->sender->send('glowlab_abandoned_cart', $storeId, $row['customer_email'], $name, [
                'name' => $name,
                'items_html' => '<ul>' . implode('', $items) . '</ul>',
                'code' => CourseworkCommand::WELCOME_COUPON,
                'percent' => self::PERCENT,
                'cart_url' => $this->storeManager->getStore($storeId)->getUrl('checkout/cart'),
            ]);
            $sent++;
        }
        return $sent;
    }
}

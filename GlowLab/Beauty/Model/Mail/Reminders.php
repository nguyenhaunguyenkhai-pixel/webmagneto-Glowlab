<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Mail;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Emails customers about products bought about a month ago. One email per customer and run.
 */
class Reminders
{
    public const DAYS = 30;

    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly Sender $sender,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly Escaper $escaper
    ) {
    }

    /** @return int emails sent */
    public function run(bool $everything = false): int
    {
        $db = $this->resource->getConnection();
        $table = $this->resource->getTableName('glowlab_reminder');
        $select = $db->select()->from($table)->where('sent_at IS NULL');
        if (!$everything) {
            $select->where('due_at <= ?', gmdate('Y-m-d H:i:s'));
        }
        $groups = [];
        foreach ($db->fetchAll($select) as $row) {
            $groups[$row['email'] . '|' . $row['store_id']][] = $row;
        }
        $sent = 0;
        foreach ($groups as $rows) {
            $storeId = (int)$rows[0]['store_id'];
            $items = [];
            foreach ($rows as $row) {
                try {
                    $product = $this->productRepository->getById((int)$row['product_id'], false, $storeId);
                } catch (NoSuchEntityException $e) {
                    continue;
                }
                if ((int)$product->getStatus() !== 1) {
                    continue;
                }
                $items[] = '<li><a href="' . $this->escaper->escapeUrl($product->getUrlInStore()) . '">'
                    . $this->escaper->escapeHtml($product->getName()) . '</a></li>';
            }
            if ($items) {
                $this->sender->send('glowlab_reorder', $storeId, $rows[0]['email'], $rows[0]['name'], [
                    'name' => $rows[0]['name'],
                    'items_html' => '<ul>' . implode('', $items) . '</ul>',
                ]);
                $sent++;
            }
            $db->update($table, ['sent_at' => gmdate('Y-m-d H:i:s')], ['entity_id IN (?)' => array_column($rows, 'entity_id')]);
        }
        return $sent;
    }
}

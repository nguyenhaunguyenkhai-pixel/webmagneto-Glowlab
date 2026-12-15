<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Mail\Reminders;
use GlowLab\Beauty\Model\Reward\Policy;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\DuplicateException;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * An invoice schedules a reorder reminder for each product bought, 30 days later.
 */
class RecordReminders implements ObserverInterface
{
    public function __construct(private readonly ResourceConnection $resource)
    {
    }

    public function execute(Observer $observer): void
    {
        $invoice = $observer->getEvent()->getInvoice();
        $order = $invoice->getOrder();
        if (!$order->getCustomerEmail()) {
            return;
        }
        $due = gmdate('Y-m-d H:i:s', strtotime((string)$invoice->getCreatedAt() . ' UTC') + Reminders::DAYS * 86400);
        $db = $this->resource->getConnection();
        $name = trim($order->getCustomerFirstname() . ' ' . $order->getCustomerLastname()) ?: (string)$order->getCustomerEmail();
        foreach ($order->getAllVisibleItems() as $item) {
            if (Policy::groupOf((string)$item->getSku()) !== null || (float)$item->getQtyInvoiced() <= 0) {
                continue;
            }
            try {
                $db->insert($this->resource->getTableName('glowlab_reminder'), [
                    'order_id' => $order->getId(),
                    'product_id' => $item->getProductId(),
                    'email' => $order->getCustomerEmail(),
                    'name' => $name,
                    'store_id' => $order->getStoreId(),
                    'due_at' => $due,
                ]);
            } catch (DuplicateException $e) {
                // Already scheduled by an earlier invoice of the same order.
            }
        }
    }
}

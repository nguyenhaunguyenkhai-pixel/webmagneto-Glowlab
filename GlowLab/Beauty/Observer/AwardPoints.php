<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Points\Ledger;
use GlowLab\Beauty\Model\Points\Policy;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;

/**
 * An invoice earns points for a signed-in customer; a credit memo takes them back.
 */
class AwardPoints implements ObserverInterface
{
    public function __construct(
        private readonly Ledger $ledger,
        private readonly ResourceConnection $resource,
        private readonly CustomerRepositoryInterface $customerRepository
    ) {
    }

    public function execute(Observer $observer): void
    {
        $event = $observer->getEvent();
        $document = $event->getInvoice() ?: $event->getCreditmemo();
        if (!$document) {
            return;
        }
        $isInvoice = (bool)$event->getInvoice();
        /** @var Order $order */
        $order = $document->getOrder();
        $customerId = (int)$order->getCustomerId();
        if (!$customerId) {
            return;
        }
        $points = Policy::pointsFor($this->net($order, $document));
        if ($points <= 0) {
            return;
        }
        $added = $isInvoice
            ? $this->ledger->add($customerId, $points, 'invoice:' . $document->getId(), (int)$order->getId(),
                (string)$order->getIncrementId())
            : $this->ledger->add($customerId, -$points, 'credit:' . $document->getId(), (int)$order->getId(),
                (string)$order->getIncrementId());
        if ($added && $isInvoice) {
            $this->promote($customerId);
        }
    }

    /** Goods paid for, in VND, after discounts and without shipping. */
    private function net(Order $order, $document): float
    {
        $amount = (float)$document->getSubtotal() + (float)$document->getDiscountAmount();
        return $order->getOrderCurrencyCode() === 'VND'
            ? $amount
            : ((float)$document->getBaseSubtotal() + (float)$document->getBaseDiscountAmount()) * Policy::VND_RATE;
    }

    /** Gold members join the VIP group, which carries the VIP prices. */
    private function promote(int $customerId): void
    {
        if (Policy::tier($this->ledger->lifetime($customerId)) !== 'gold') {
            return;
        }
        $db = $this->resource->getConnection();
        $vip = (int)$db->fetchOne(
            $db->select()->from($this->resource->getTableName('customer_group'), 'customer_group_id')
                ->where('customer_group_code = ?', 'VIP')
        );
        $customer = $this->customerRepository->getById($customerId);
        if ($vip && (int)$customer->getGroupId() !== $vip) {
            $this->customerRepository->save($customer->setGroupId($vip));
        }
    }
}

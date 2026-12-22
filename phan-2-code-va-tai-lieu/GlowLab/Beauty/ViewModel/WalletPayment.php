<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\View\Asset\Repository as AssetRepository;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Sales\Model\Order;

/** Success page: the QR code, amount and transfer note for an order paid by e-wallet. */
class WalletPayment implements ArgumentInterface
{
    public const METHOD = 'glowlab_ewallet';
    public const NOTE_PREFIX = 'GLOWLAB';

    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly AssetRepository $assets
    ) {
    }

    /** The order just placed, when it was paid by e-wallet. */
    public function order(): ?Order
    {
        $order = $this->checkoutSession->getLastRealOrder();
        if (!$order || !$order->getId() || $order->getPayment()?->getMethod() !== self::METHOD) {
            return null;
        }
        return $order;
    }

    public function amount(Order $order): string
    {
        return $order->formatPriceTxt($order->getGrandTotal());
    }

    public function note(Order $order): string
    {
        return self::NOTE_PREFIX . ' ' . $order->getIncrementId();
    }

    public function qrUrl(): string
    {
        return $this->assets->getUrl('GlowLab_Beauty::images/momo-qr.jpg');
    }
}

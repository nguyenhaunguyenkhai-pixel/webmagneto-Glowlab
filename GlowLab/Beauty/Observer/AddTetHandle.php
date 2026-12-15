<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Tet\Settings;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * While Tet mode is on, every storefront page gets the glowlab_tet layout.
 */
class AddTetHandle implements ObserverInterface
{
    public function __construct(private readonly Settings $settings)
    {
    }

    public function execute(Observer $observer): void
    {
        if ($this->settings->isActive()) {
            $observer->getEvent()->getLayout()->getUpdate()->addHandle('glowlab_tet');
        }
    }
}

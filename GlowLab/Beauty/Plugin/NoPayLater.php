<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use Magento\Paypal\Model\Bml;

/**
 * Pay Later (PayPal Credit) is not offered: only the plain PayPal payment is in scope.
 */
class NoPayLater
{
    public function afterIsAvailable(Bml $subject, bool $result): bool
    {
        return false;
    }

    public function afterIsActive(Bml $subject, bool $result): bool
    {
        return false;
    }
}

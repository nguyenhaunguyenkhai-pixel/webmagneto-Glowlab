<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Cron;

use GlowLab\Beauty\Model\Mail\AbandonedCarts;
use GlowLab\Beauty\Model\Mail\Reminders;

/**
 * Hourly job: reorder reminders that are due and carts left behind.
 */
class Mailings
{
    public function __construct(private readonly Reminders $reminders, private readonly AbandonedCarts $carts)
    {
    }

    public function execute(): void
    {
        $this->reminders->run();
        $this->carts->run();
    }
}

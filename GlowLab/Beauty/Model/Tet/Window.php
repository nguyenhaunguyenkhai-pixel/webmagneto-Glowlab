<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Tet;

/**
 * Decides whether Tet mode is on. Dates are YYYY-MM-DD in the shop's local time.
 */
class Window
{
    public static function isOn(bool $enabled, string $today, string $start, string $end): bool
    {
        $valid = fn (string $date) => (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
        if (!$enabled || !$valid($today) || !$valid($start) || !$valid($end)) {
            return false;
        }
        return $today >= $start && $today <= $end;
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Points;

/**
 * Daily check-in and the lucky wheel. Each is paid once per customer per day (Vietnam time):
 * the ledger reason carries the date, and a reason can only be written once.
 */
class Daily
{
    public function __construct(private readonly Ledger $ledger)
    {
    }

    public function today(): string
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone(Policy::TIMEZONE)))->format('Y-m-d');
    }

    /** @return array{checked_in: bool, spun: bool, streak: int, cycle: int} cycle = days done in the current 7-day round */
    public function status(int $customerId): array
    {
        $today = $this->today();
        $streak = Policy::streak($this->days($customerId), $today);
        $checked = $this->ledger->has("checkin:$customerId:$today");
        // A finished round starts again: after day 7 the strip is empty until the next check-in.
        $cycle = $streak % Policy::STREAK_DAYS;
        if ($cycle === 0 && $streak > 0 && $checked) {
            $cycle = Policy::STREAK_DAYS;
        }
        return [
            'checked_in' => $checked,
            'spun' => $this->ledger->has("spin:$customerId:$today"),
            'streak' => $streak,
            'cycle' => $cycle,
        ];
    }

    /** @return array{points: int, bonus: int, streak: int}|null null when already claimed today */
    public function checkIn(int $customerId): ?array
    {
        $today = $this->today();
        if (!$this->ledger->add($customerId, Policy::CHECKIN_POINTS, "checkin:$customerId:$today", null, $today)) {
            return null;
        }
        $streak = Policy::streak($this->days($customerId), $today);
        $bonus = 0;
        if ($streak > 0 && $streak % Policy::STREAK_DAYS === 0
            && $this->ledger->add($customerId, Policy::STREAK_BONUS, "streak:$customerId:$today", null, (string)$streak)
        ) {
            $bonus = Policy::STREAK_BONUS;
        }
        return ['points' => Policy::CHECKIN_POINTS, 'bonus' => $bonus, 'streak' => $streak];
    }

    /** @return array{slice: int, points: int}|null null when already spun today */
    public function spin(int $customerId, ?int $roll = null): ?array
    {
        $today = $this->today();
        $slice = Policy::wheelSlice($roll ?? random_int(1, 100));
        $points = Policy::WHEEL[$slice];
        if (!$this->ledger->add($customerId, $points, "spin:$customerId:$today", null, (string)$points)) {
            return null;
        }
        return ['slice' => $slice, 'points' => $points];
    }

    /** @return string[] days (Y-m-d) with a check-in, newest first */
    private function days(int $customerId): array
    {
        $days = [];
        foreach ($this->ledger->reasons($customerId, "checkin:$customerId:", 40) as $reason) {
            $days[] = substr($reason, strrpos($reason, ':') + 1);
        }
        return $days;
    }
}

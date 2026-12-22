<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Points;

/**
 * Reward points: how many an order earns, the member tiers and what a redemption costs.
 */
class Policy
{
    public const VND_PER_POINT = 1000;
    public const SILVER = 2000;
    public const GOLD = 5000;
    public const REDEEM_COST = 1000;
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';
    /** Daily check-in, with a bonus on every 7th day in a row. */
    public const CHECKIN_POINTS = 5;
    public const STREAK_DAYS = 7;
    public const STREAK_BONUS = 30;
    /** Inviting a friend: paid when the friend creates an account, at most MAX_REFERRALS times per member. */
    public const REFERRER_BONUS = 100;
    public const WELCOME_BONUS = 50;
    public const MAX_REFERRALS = 20;
    /** Lucky wheel, once a day: points on each slice and how likely each slice is (weights add up to 100). */
    public const WHEEL = [5, 10, 5, 20, 10, 30, 5, 100];
    public const WHEEL_WEIGHTS = [20, 16, 20, 12, 16, 8, 6, 2];
    public const REDEEM_PERCENT = 5;
    public const VOUCHER_DAYS = 60;
    public const RULE_NAME = 'GlowLab points voucher';
    public const VND_RATE = 26300;

    public static function pointsFor(float $vnd): int
    {
        return $vnd <= 0 ? 0 : intdiv((int)floor($vnd), self::VND_PER_POINT);
    }

    /** Tier by points earned over time (spent points do not count). */
    public static function tier(int $lifetime): string
    {
        return $lifetime >= self::GOLD ? 'gold' : ($lifetime >= self::SILVER ? 'silver' : 'member');
    }

    /** @return array{tier: string, need: int}|null */
    public static function next(int $lifetime): ?array
    {
        if ($lifetime >= self::GOLD) {
            return null;
        }
        return $lifetime >= self::SILVER
            ? ['tier' => 'gold', 'need' => self::GOLD - $lifetime]
            : ['tier' => 'silver', 'need' => self::SILVER - $lifetime];
    }

    /** Slice index 0..7 for a roll from 1 to 100. */
    public static function wheelSlice(int $roll): int
    {
        $roll = max(1, min(100, $roll));
        $sum = 0;
        foreach (self::WHEEL_WEIGHTS as $index => $weight) {
            $sum += $weight;
            if ($roll <= $sum) {
                return $index;
            }
        }
        return count(self::WHEEL) - 1;
    }

    /**
     * Days in a row ending today (or yesterday, if today is not claimed yet).
     *
     * @param string[] $dates claimed days as Y-m-d
     */
    public static function streak(array $dates, string $today): int
    {
        $set = array_flip($dates);
        $day = new \DateTimeImmutable($today);
        if (!isset($set[$day->format('Y-m-d')])) {
            $day = $day->modify('-1 day');
        }
        $count = 0;
        while (isset($set[$day->format('Y-m-d')])) {
            $count++;
            $day = $day->modify('-1 day');
        }
        return $count;
    }

    /** Invite code for a customer id: not secret, just not the bare number. */
    public static function inviteCode(int $customerId): string
    {
        return 'GL' . strtoupper(base_convert((string)($customerId * 7 + 1234), 10, 36));
    }

    public static function decodeInvite(string $code): int
    {
        if (!preg_match('~^GL([0-9A-Z]{2,8})$~', strtoupper(trim($code)), $m)) {
            return 0;
        }
        $value = (int)base_convert(strtolower($m[1]), 36, 10) - 1234;
        return $value > 0 && $value % 7 === 0 ? intdiv($value, 7) : 0;
    }

    public static function canRedeem(int $balance): bool
    {
        return $balance >= self::REDEEM_COST;
    }

    public static function couponCode(string $random): string
    {
        return 'GLP-' . strtoupper($random);
    }
}

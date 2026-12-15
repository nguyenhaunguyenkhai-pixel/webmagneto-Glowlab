<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Points;

/**
 * Reward points: how many an order earns, the member tiers and what a redemption costs.
 */
class Policy
{
    public const VND_PER_POINT = 10000;
    public const SILVER = 200;
    public const GOLD = 500;
    public const REDEEM_COST = 100;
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

    public static function canRedeem(int $balance): bool
    {
        return $balance >= self::REDEEM_COST;
    }

    public static function couponCode(string $random): string
    {
        return 'GLP-' . strtoupper($random);
    }
}

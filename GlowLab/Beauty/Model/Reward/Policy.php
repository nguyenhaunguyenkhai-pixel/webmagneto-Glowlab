<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Reward;

/**
 * Which free items an order may hold. Thresholds are in the base currency (USD).
 * The cart price rules only take 100% off the free SKUs; the thresholds are enforced here.
 */
class Policy
{
    public const GROUPS = [
        'sample' => ['min' => 19.0, 'max' => 2, 'skus' => ['GL-SAMPLE-TONER', 'GL-SAMPLE-SERUM', 'GL-SAMPLE-CREAM']],
        'gift' => ['min' => 38.0, 'max' => 1, 'skus' => ['GL-GIFT-CLEANSER', 'GL-GIFT-LOTION']],
        // 3,000,000 VND at 26,300. The customer takes this gift or BIG_DISCOUNT, never both.
        'big' => ['min' => 114.0684, 'max' => 1, 'skus' => ['GL-GIFT-SUNSCREEN']],
    ];

    /** 300,000 VND. The rule column keeps only 4 decimals, so the plugin writes this value into the rule. */
    public const BIG_DISCOUNT = 11.406844;
    public const DISCOUNT_RULE = 'GlowLab milestone 3tr';

    /** @param array<int|string, string> $rewards SKUs of the free items already in the cart */
    public static function bigDiscount(float $paidSubtotal, array $rewards): bool
    {
        return self::allowed('big', $paidSubtotal) > 0 && !array_intersect(self::GROUPS['big']['skus'], $rewards);
    }

    /** How full the progress bar is. The three milestones sit at equal distances. */
    public static function barPercent(float $paidSubtotal): int
    {
        $from = 0.0;
        $done = 0.0;
        foreach (self::GROUPS as $rule) {
            if ($paidSubtotal + 0.0001 < $rule['min']) {
                $done += max(0.0, $paidSubtotal - $from) / ($rule['min'] - $from);
                break;
            }
            $done++;
            $from = $rule['min'];
        }
        return (int)round($done / count(self::GROUPS) * 100);
    }

    public static function groupOf(string $sku): ?string
    {
        foreach (self::GROUPS as $group => $rule) {
            if (in_array($sku, $rule['skus'], true)) {
                return $group;
            }
        }
        return null;
    }

    public static function allowed(string $group, float $paidSubtotal): int
    {
        return $paidSubtotal + 0.0001 >= self::GROUPS[$group]['min'] ? self::GROUPS[$group]['max'] : 0;
    }

    /**
     * @param array<int|string, string> $rewards cart key => SKU, in the order they were added
     * @return array<int, int|string> keys that must leave the cart
     */
    public static function excess(array $rewards, float $paidSubtotal): array
    {
        $kept = [];
        $seen = [];
        $drop = [];
        foreach ($rewards as $key => $sku) {
            $group = self::groupOf($sku);
            if ($group === null) {
                continue;
            }
            $kept[$group] = $kept[$group] ?? 0;
            if (isset($seen[$sku]) || $kept[$group] >= self::allowed($group, $paidSubtotal)) {
                $drop[] = $key;
                continue;
            }
            $seen[$sku] = true;
            $kept[$group]++;
        }
        return $drop;
    }
}

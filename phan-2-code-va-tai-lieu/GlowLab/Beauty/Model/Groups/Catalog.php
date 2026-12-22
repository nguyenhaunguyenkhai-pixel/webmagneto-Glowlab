<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Groups;

/**
 * Customer groups and the sales planned for them: one source for the benefits page and for glowlab:groups.
 * Texts are English source strings, translated in the templates.
 */
class Catalog
{
    public const MEMBER = 'Member';
    public const SPA = 'Spa Partner';
    public const STUDENT = 'Student';
    public const VIP = 'VIP';
    public const GUEST = 'NOT LOGGED IN';

    /** Magento's default groups, renamed by glowlab:groups. */
    public const RENAMES = [1 => self::MEMBER, 2 => self::SPA, 3 => self::STUDENT];

    public const SPA_QTY = 6;
    public const SPA_PERCENT = 15;
    public const STUDENT_COUPON = 'GLOWSTUDENT';
    public const STUDENT_PERCENT = 10;
    public const VIP_EARLY_DAYS = 2;

    /** Groups that open a sale on the member date. */
    public const MEMBERS = [self::MEMBER, self::SPA, self::STUDENT];

    public const GROUPS = [
        self::GUEST => [
            'name' => 'Guest',
            'who' => 'Shopping without signing in.',
            'join' => 'No account needed.',
            'perks' => ['Free samples and a mini gift when the order reaches the threshold', 'Tet and welcome codes shown on the site'],
        ],
        self::MEMBER => [
            'name' => 'Member',
            'who' => 'Everyone who has a GlowLab account.',
            'join' => 'Create an account. New accounts join this group.',
            'perks' => ['Welcome code GLOWNEW and thank-you code GLOWTHANKS', 'Reward points, daily check-in and lucky wheel', 'Member prices in every sale'],
        ],
        self::VIP => [
            'name' => 'VIP',
            'who' => 'Our most loyal customers.',
            'join' => 'Reach the Gold tier (5,000 points earned), or by invitation from GlowLab.',
            'perks' => ['10% off every product, all year', 'Free delivery on every order', 'Each sale opens to you 2 days early, with a deeper discount'],
        ],
        self::SPA => [
            'name' => 'Spa and salon partner',
            'who' => 'Spas, salons and beauty studios that buy for their clients.',
            'join' => 'Contact GlowLab with your business details. We add you to the group.',
            'perks' => ['15% off when you buy 6 or more of the same product', 'Member prices in every sale'],
        ],
        self::STUDENT => [
            'name' => 'Student',
            'who' => 'Students at a college or university.',
            'join' => 'Send a photo of your student card through the contact page. We add you to the group.',
            'perks' => ['Code GLOWSTUDENT: 10% off skincare', 'Member prices in every sale'],
        ],
    ];

    /** Each sale: VIP opens first; the member groups open later. Dates are inclusive. */
    public const SALES = [
        'year-end' => [
            'title' => 'Year-end sale',
            'vip' => ['from' => '2026-12-22', 'to' => '2026-12-31', 'percent' => 15],
            'members' => ['from' => '2026-12-24', 'to' => '2026-12-31', 'percent' => 10],
        ],
        'women-day' => [
            'title' => "Women's Day sale",
            'vip' => ['from' => '2027-03-04', 'to' => '2027-03-09', 'percent' => 15],
            'members' => ['from' => '2027-03-06', 'to' => '2027-03-09', 'percent' => 10],
        ],
        'mid-year' => [
            'title' => 'Mid-year sale',
            'vip' => ['from' => '2027-06-03', 'to' => '2027-06-08', 'percent' => 20],
            'members' => ['from' => '2027-06-05', 'to' => '2027-06-08', 'percent' => 12],
        ],
    ];

    /** 'vip' for VIP, 'members' for the member groups, null for guests and unknown groups. */
    public static function audience(string $groupCode): ?string
    {
        if ($groupCode === self::VIP) {
            return 'vip';
        }
        return in_array($groupCode, self::MEMBERS, true) ? 'members' : null;
    }

    /** upcoming, running or over, for one audience of one sale on a Y-m-d day. */
    public static function state(array $window, string $today): string
    {
        if ($today < $window['from']) {
            return 'upcoming';
        }
        return $today > $window['to'] ? 'over' : 'running';
    }

    /** Sale keys running for this group today. */
    public static function running(string $groupCode, string $today): array
    {
        $audience = self::audience($groupCode);
        if ($audience === null) {
            return [];
        }
        return array_keys(array_filter(
            self::SALES,
            fn (array $sale) => self::state($sale[$audience], $today) === 'running'
        ));
    }

    /** True while any member window is open: guests then see a sign-in prompt. */
    public static function memberSaleOn(string $today): bool
    {
        foreach (self::SALES as $sale) {
            if (self::state($sale['members'], $today) === 'running') {
                return true;
            }
        }
        return false;
    }

    /** Sales not over yet, soonest first. */
    public static function calendar(string $today): array
    {
        $left = array_filter(self::SALES, fn (array $sale) => $sale['members']['to'] >= $today);
        uasort($left, fn (array $a, array $b) => strcmp($a['vip']['from'], $b['vip']['from']));
        return $left;
    }
}

<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/groups.test.php
declare(strict_types=1);

require __DIR__ . '/../../Model/Groups/Catalog.php';

use GlowLab\Beauty\Model\Groups\Catalog;

$passed = 0;
$check = function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL $name\n");
        exit(1);
    }
    $passed++;
};

// Every sale: VIP opens exactly VIP_EARLY_DAYS before members, ends the same day, and gets the deeper discount.
foreach (Catalog::SALES as $key => $sale) {
    $gap = (strtotime($sale['members']['from']) - strtotime($sale['vip']['from'])) / 86400;
    $check((int)$gap === Catalog::VIP_EARLY_DAYS, "$key: VIP opens early");
    $check($sale['vip']['to'] === $sale['members']['to'], "$key: same last day");
    $check($sale['vip']['percent'] > $sale['members']['percent'], "$key: VIP discount deeper");
    $check($sale['vip']['percent'] > 10, "$key: VIP sale beats the 10% VIP price");
}

$check(Catalog::audience('VIP') === 'vip', 'VIP audience');
$check(Catalog::audience('Student') === 'members', 'student is a member audience');
$check(Catalog::audience('Spa Partner') === 'members', 'spa partner is a member audience');
$check(Catalog::audience('NOT LOGGED IN') === null, 'guests get no sale');
$check(Catalog::audience('Wholesale') === null, 'unknown group gets no sale');

$check(Catalog::running('VIP', '2026-12-22') === ['year-end'], 'VIP opens on the first day');
$check(Catalog::running('Member', '2026-12-22') === [], 'members wait on the VIP day');
$check(Catalog::running('Member', '2026-12-24') === ['year-end'], 'members open two days later');
$check(Catalog::running('Member', '2026-12-31') === ['year-end'], 'last day still running');
$check(Catalog::running('VIP', '2027-01-01') === [], 'over the next day');
$check(Catalog::running('NOT LOGGED IN', '2026-12-25') === [], 'guest never in a sale');

$check(!Catalog::memberSaleOn('2026-12-23'), 'no guest prompt during the VIP-only days');
$check(Catalog::memberSaleOn('2027-03-06'), 'guest prompt while members shop');
$check(Catalog::state(Catalog::SALES['mid-year']['vip'], '2027-06-02') === 'upcoming', 'upcoming before start');

$check(array_keys(Catalog::calendar('2027-01-05')) === ['women-day', 'mid-year'], 'calendar drops past sales, soonest first');
$check(count(Catalog::GROUPS) === 5, 'five groups described');
foreach (Catalog::GROUPS as $code => $group) {
    $check($group['perks'] !== [] && $group['join'] !== '', "$code has perks and a way in");
}

echo "ok, $passed checks\n";

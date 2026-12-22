<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/points.test.php
declare(strict_types=1);

require __DIR__ . '/../../Model/Points/Policy.php';

use GlowLab\Beauty\Model\Points\Policy;

$passed = 0;
$check = function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL $name\n");
        exit(1);
    }
    $passed++;
};

$check(Policy::pointsFor(0) === 0, 'no points for nothing');
$check(Policy::pointsFor(999) === 0, 'under one step');
$check(Policy::pointsFor(1000) === 1, 'one point');
$check(Policy::pointsFor(200000) === 200, 'a 200,000 VND order earns 200 points');
$check(Policy::pointsFor(3550500) === 3550, 'a 3.55 million order');
$check(Policy::pointsFor(-500) === 0, 'never negative');
$check(Policy::tier(0) === 'member', 'new member');
$check(Policy::tier(1999) === 'member', 'just under silver');
$check(Policy::tier(2000) === 'silver', 'silver');
$check(Policy::tier(4999) === 'silver', 'just under gold');
$check(Policy::tier(5000) === 'gold', 'gold');
$check(Policy::next(0) === ['tier' => 'silver', 'need' => 2000], 'next tier from zero');
$check(Policy::next(3500) === ['tier' => 'gold', 'need' => 1500], 'next tier from silver');
$check(Policy::next(9000) === null, 'gold is the top');
$check(!Policy::canRedeem(999), 'not enough points');
$check(Policy::canRedeem(1000), 'enough points');
$check(Policy::couponCode('abcdef12') === 'GLP-ABCDEF12', 'coupon code');

// Lucky wheel: every roll maps to a slice, the weights add up to 100 and the chances match them.
$check(array_sum(Policy::WHEEL_WEIGHTS) === 100, 'wheel weights add up to 100');
$check(count(Policy::WHEEL) === count(Policy::WHEEL_WEIGHTS), 'one weight per slice');
$counts = array_fill(0, count(Policy::WHEEL), 0);
for ($roll = 1; $roll <= 100; $roll++) {
    $counts[Policy::wheelSlice($roll)]++;
}
$check($counts === Policy::WHEEL_WEIGHTS, 'slice chances follow the weights');
$check(Policy::wheelSlice(0) === 0 && Policy::wheelSlice(101) === 7, 'rolls out of range are clamped');

// Check-in streak.
$check(Policy::streak([], '2026-12-19') === 0, 'no check-ins');
$check(Policy::streak(['2026-12-19'], '2026-12-19') === 1, 'today only');
$check(Policy::streak(['2026-12-18', '2026-12-17'], '2026-12-19') === 2, 'streak alive until the end of today');
$check(Policy::streak(['2026-12-19', '2026-12-18', '2026-12-16'], '2026-12-19') === 2, 'a gap ends the streak');
$check(Policy::streak(['2026-12-16'], '2026-12-19') === 0, 'a missed day resets it');

// Invite codes.
$check(Policy::decodeInvite(Policy::inviteCode(5)) === 5, 'invite code round trip');
$check(Policy::decodeInvite(Policy::inviteCode(123456)) === 123456, 'invite code for a large id');
$check(Policy::decodeInvite('GLZZZZ') === 0 && Policy::decodeInvite('') === 0 && Policy::decodeInvite('xx') === 0, 'bad invite codes');
$check(Policy::decodeInvite(strtolower(Policy::inviteCode(9))) === 9, 'invite code is not case sensitive');

echo "ok, $passed checks\n";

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
$check(Policy::pointsFor(9999) === 0, 'under one step');
$check(Policy::pointsFor(10000) === 1, 'one point');
$check(Policy::pointsFor(3550500) === 355, 'a 3.55 million order');
$check(Policy::pointsFor(-500) === 0, 'never negative');
$check(Policy::tier(0) === 'member', 'new member');
$check(Policy::tier(199) === 'member', 'just under silver');
$check(Policy::tier(200) === 'silver', 'silver');
$check(Policy::tier(499) === 'silver', 'just under gold');
$check(Policy::tier(500) === 'gold', 'gold');
$check(Policy::next(0) === ['tier' => 'silver', 'need' => 200], 'next tier from zero');
$check(Policy::next(350) === ['tier' => 'gold', 'need' => 150], 'next tier from silver');
$check(Policy::next(900) === null, 'gold is the top');
$check(!Policy::canRedeem(99), 'not enough points');
$check(Policy::canRedeem(100), 'enough points');
$check(Policy::couponCode('abcdef12') === 'GLP-ABCDEF12', 'coupon code');

echo "ok, $passed checks\n";

<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/rewards.test.php
declare(strict_types=1);

require __DIR__ . '/../../Model/Reward/Policy.php';

use GlowLab\Beauty\Model\Reward\Policy;

$passed = 0;
$check = function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL $name\n");
        exit(1);
    }
    $passed++;
};
$three = [1 => 'GL-SAMPLE-TONER', 2 => 'GL-SAMPLE-SERUM', 3 => 'GL-SAMPLE-CREAM'];

$check(Policy::groupOf('GL-TONER') === null, 'a normal product is not free');
$check(Policy::allowed('sample', 18.99) === 0, 'below the sample threshold');
$check(Policy::allowed('sample', 19.0) === 2, 'at the sample threshold');
$check(Policy::allowed('gift', 37.0) === 0, 'below the gift threshold');
$check(Policy::excess($three, 20) === [3], 'a third sample leaves');
$check(Policy::excess($three, 5) === [1, 2, 3], 'all leave when the order shrinks');
$check(Policy::excess([1 => 'GL-SAMPLE-TONER', 2 => 'GL-SAMPLE-TONER'], 20) === [2], 'no duplicate sample');
$check(Policy::excess([7 => 'GL-GIFT-LOTION', 8 => 'GL-GIFT-CLEANSER'], 40) === [8], 'one gift only');
$check(Policy::excess([1 => 'GL-SAMPLE-TONER', 7 => 'GL-GIFT-LOTION'], 25) === [7], 'sample stays, gift leaves');

$min = Policy::GROUPS['big']['min'];
$check(Policy::allowed('big', 114.0) === 0, 'below 3,000,000 VND');
$check(Policy::allowed('big', 114.07) === 1, 'from 3,000,000 VND');
$check(!Policy::bigDiscount(114.0, []), 'no discount below the milestone');
$check(Policy::bigDiscount(114.07, []), 'discount at the milestone');
$check(!Policy::bigDiscount(120, ['GL-GIFT-SUNSCREEN']), 'choosing the gift replaces the discount');
$check(Policy::bigDiscount(120, ['GL-SAMPLE-TONER']), 'samples do not replace the discount');
$check(Policy::excess([9 => 'GL-GIFT-SUNSCREEN'], 100) === [9], 'the big gift leaves when the order shrinks');
$check(Policy::barPercent(0) === 0, 'empty bar');
$check(Policy::barPercent(19.0) === 33, 'first mark');
$check(Policy::barPercent(38.0) === 67, 'second mark');
$check(Policy::barPercent($min) === 100, 'full bar');
$check(Policy::barPercent(500) === 100, 'never past full');
$check(Policy::barPercent(9.5) === 17, 'half way to the first mark');
$check(round(Policy::BIG_DISCOUNT * 26300) === 300000.0, 'the discount shows as 300,000 VND');

echo "ok, $passed checks\n";

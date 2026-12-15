<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/tet.test.php
declare(strict_types=1);

require __DIR__ . '/../../Model/Tet/Window.php';

use GlowLab\Beauty\Model\Tet\Window;

$passed = 0;
$check = function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL $name\n");
        exit(1);
    }
    $passed++;
};
$on = fn (bool $enabled, string $today) => Window::isOn($enabled, $today, '2026-12-10', '2027-02-20');

$check($on(true, '2026-12-10'), 'first day is on');
$check($on(true, '2027-02-20'), 'last day is on');
$check($on(true, '2027-02-06'), 'Tet day is on');
$check(!$on(true, '2026-12-09'), 'day before start is off');
$check(!$on(true, '2027-02-21'), 'day after end is off');
$check(!$on(false, '2027-02-06'), 'switch off wins');
$check(!Window::isOn(true, '2027-02-06', '', '2027-02-20'), 'missing start date is off');
$check(!Window::isOn(true, '2027-02-06', '2026-12-10', 'soon'), 'bad end date is off');
$check(!Window::isOn(true, 'today', '2026-12-10', '2027-02-20'), 'bad today is off');

echo "ok, $passed checks\n";

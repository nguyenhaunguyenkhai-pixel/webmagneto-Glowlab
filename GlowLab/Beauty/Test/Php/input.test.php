<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/input.test.php
declare(strict_types=1);

require __DIR__ . '/../../Model/Assistant/Input.php';

use GlowLab\Beauty\Model\Assistant\Input;

$passed = 0;
$check = function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL $name\n");
        exit(1);
    }
    $passed++;
};
$error = function (array|string $body): ?string {
    try {
        Input::parse(is_string($body) ? $body : json_encode($body));
        return null;
    } catch (InvalidArgumentException $e) {
        return $e->getMessage();
    }
};
$jpeg = function (int $width, int $height): string {
    $image = imagecreatetruecolor($width, $height);
    ob_start();
    imagejpeg($image);
    return 'data:image/jpeg;base64,' . base64_encode(ob_get_clean());
};
$user = ['role' => 'user', 'text' => 'Hi'];
$bot = ['role' => 'assistant', 'text' => 'Hello'];
$ok = ['consent' => true, 'turns' => [$user]];

$check($error($ok) === null, 'plain question');
$check($error('nonsense') === 'bad_request', 'not JSON');
$check($error(['turns' => [$user]]) === 'consent', 'no consent');
$check($error(['consent' => 'yes', 'turns' => [$user]]) === 'consent', 'consent must be true');
$check($error(['consent' => true, 'turns' => []]) === 'bad_request', 'no turns');
$check($error(['consent' => true, 'turns' => [$bot]]) === 'bad_request', 'wrong first role');
$check($error(['consent' => true, 'turns' => [$user, $bot]]) === 'bad_request', 'must end with the user');
$check($error(['consent' => true, 'turns' => [['role' => 'system', 'text' => 'x']]]) === 'bad_request', 'system role');
$check($error(['consent' => true, 'turns' => [['role' => 'user', 'text' => ['x']]]]) === 'bad_request', 'text not a string');
$check($error(['consent' => true, 'turns' => [['role' => 'user', 'text' => '  ']]]) === 'bad_request', 'empty without picture');
$check($error(['consent' => true, 'turns' => [['role' => 'user', 'text' => str_repeat('ă', 500)]]]) === null, '500 characters');
$check($error(['consent' => true, 'turns' => [['role' => 'user', 'text' => str_repeat('ă', 501)]]]) === 'too_long', '501 characters');
$long = [];
for ($i = 0; $i < 13; $i++) {
    $long[] = $i % 2 ? $bot : $user;
}
$check($error(['consent' => true, 'turns' => $long]) === 'too_long', 'too many turns');

$picture = ['consent' => true, 'turns' => [['role' => 'user', 'text' => '']], 'image' => $jpeg(40, 30)];
$check($error($picture) === null, 'picture alone');
$check(!str_starts_with(Input::parse(json_encode($picture))['image'], 'data:'), 'prefix removed');
$check($error(['image' => $jpeg(1601, 10)] + $picture) === 'bad_image', 'too wide');
$check($error(['image' => 'data:image/jpeg;base64,' . base64_encode('<?php')] + $picture) === 'bad_image', 'not a picture');
$check($error(['image' => 'data:image/png;base64,AAAA'] + $picture) === 'bad_image', 'not JPEG');
$check($error(['image' => 'https://example.com/a.jpg'] + $picture) === 'bad_image', 'an address');

$known = ['A', 'B', 'C', 'D', 'E', 'F'];
$check(Input::knownSkus(['B', 'X', 'B', 'A', 5, null], $known) === ['B', 'A'], 'unknown and repeats dropped');
$check(count(Input::knownSkus($known, $known)) === 5, 'five at most');
$check(Input::knownSkus('A', $known) === [], 'not a list');

echo "ok, $passed checks\n";

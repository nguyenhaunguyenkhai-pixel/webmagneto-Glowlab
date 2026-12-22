<?php
// Run: bin/cli php app/code/GlowLab/Beauty/Test/Php/chatbot.test.php
// Checks how the built-in chatbot picks a topic from Vietnamese (with or without accents), English, Chinese and French.
declare(strict_types=1);

require __DIR__ . '/../../../../../../vendor/autoload.php';

use GlowLab\Beauty\Model\Chatbot\Brain;

$brain = (new ReflectionClass(Brain::class))->newInstanceWithoutConstructor();
$passed = 0;
$check = function (string $message, ?string $expected) use ($brain, &$passed): void {
    $got = $brain->topic($message);
    if ($got !== $expected) {
        fwrite(STDERR, "FAIL '$message': expected " . var_export($expected, true) . ', got ' . var_export($got, true) . "\n");
        exit(1);
    }
    $passed++;
};

$check('Giao hàng bao lâu vậy shop?', 'shipping');
$check('giao hang mat bao nhieu tien ship', 'shipping');
$check('how long is delivery', 'shipping');
$check('配送要多久', 'shipping');
$check('Quelle est la livraison ?', 'shipping');
$check('Có thể thanh toán khi nhận hàng không', 'payment');
$check('can I pay by card', 'payment');
$check('Tôi muốn đổi trả sản phẩm', 'return');
$check('how do I get a refund', 'return');
$check('Hàng bị vỡ thì sao', 'warranty');
$check('Mã giảm giá hôm nay là gì', 'promo');
$check('do you have a coupon', 'promo');
$check('cách tích điểm', 'points');
$check('vòng quay may mắn', 'points');
$check('Tôi muốn gặp nhân viên', 'contact');
$check('cho mình xin số zalo', 'contact');
$check('cửa hàng ở đâu', 'hours');
$check('Tết này shop nghỉ khi nào', 'tet');
$check('da dầu dùng gì', 'skin');
$check('hàng có chính hãng không', 'authentic');
$check('cảm ơn bạn', 'thanks');
$check('xin chào', 'greeting');
// Words inside other words must not count: "code" in "decode", "cod" in "code".
$check('zzzz qqqq', null);
$check('', null);
$check('settings', null);

echo "ok, $passed checks\n";

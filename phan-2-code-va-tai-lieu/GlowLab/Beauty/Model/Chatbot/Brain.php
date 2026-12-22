<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Chatbot;

use GlowLab\Beauty\Model\Points\Policy;
use GlowLab\Beauty\Model\Tet\Settings as Tet;
use GlowLab\Beauty\ViewModel\Contact;
use GlowLab\Beauty\ViewModel\Shipping;
use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * The rule-based chatbot: picks a topic from keywords (Vietnamese with or without accents, English, Chinese,
 * French) and answers with the shop's own facts. No outside service is called. When no topic fits it looks
 * for products by name, then offers the topics and the contact channels.
 */
class Brain implements ArgumentInterface
{
    /** topic => keywords, written without accents and in lower case */
    private const TOPICS = [
        'greeting' => ['xin chao', 'chao ban', 'hello', 'hi ', 'hey ', 'alo ', 'bonjour', 'salut', '你好', '您好'],
        'shipping' => ['giao hang', 'van chuyen', 'phi ship', 'ship ', 'bao lau', 'delivery', 'shipping', 'deliver', 'livraison', 'expedition', '配送', '运费', '送货', '多久'],
        'payment' => ['thanh toan', 'tra tien', 'cod ', 'chuyen khoan', 'the tin dung', 'vi dien tu', 'payment', 'pay ', 'card ', 'paiement', 'payer', '付款', '支付', '货到付款'],
        'return' => ['doi tra', 'hoan tien', 'tra hang', 'doi hang', 'return', 'refund', 'exchange', 'retour', 'rembours', 'echange', '退货', '退款', '换货', '退换'],
        'warranty' => ['bao hanh', 'bi loi', 'bi vo', 'hu hong', 'hang loi', 'warranty', 'damaged', 'broken', 'faulty', 'garantie', 'abime', 'casse', '保修', '破损', '质量问题'],
        'promo' => ['ma giam', 'giam gia', 'khuyen mai', 'uu dai', 'voucher', 'coupon', 'discount', 'promo', 'sale ', 'code ', 'reduction', 'promotion', '优惠', '折扣', '优惠码', 'glownew', 'glowtet'],
        'points' => ['diem thuong', 'tich diem', 'diem tich', 'hang thanh vien', 'vong quay', 'diem danh', 'moi ban', 'points', 'loyalty', 'reward', 'lucky wheel', 'check-in', 'invite', 'fidelite', 'parrain', '积分', '会员', '签到', '转盘', '邀请'],
        'tracking' => ['tra cuu don', 'don hang cua toi', 'theo doi don', 'ma don', 'order status', 'track ', 'my order', 'order lookup', 'suivi', 'ma commande', '订单查询', '我的订单', '查订单'],
        'skin' => ['da dau', 'da kho', 'da nhay cam', 'da hon hop', 'mun ', 'tham ', 'lao hoa', 'quy trinh', 'routine', 'skin', 'oily', 'acne', 'peau', 'routine soin', '肤质', '护肤', '痘', '干皮', '油皮'],
        'contact' => ['nhan vien', 'tu van vien', 'lien he', 'hotline', 'zalo', 'so dien thoai', 'gap nguoi', 'contact', 'human', 'agent', 'phone ', 'email ', 'conseiller', 'joindre', '联系', '客服', '人工', '电话'],
        'hours' => ['gio mo cua', 'gio lam viec', 'dia chi', 'cua hang o dau', 'mo cua', 'opening hours', 'hours', 'address', 'where are you', 'store ', 'horaires', 'adresse', '营业时间', '地址', '门店'],
        'tet' => ['tet ', 'lich nghi', 'nghi tet', 'qua tet', 'lunar new year', 'nouvel an', 'têt', '春节', '过年', '新年'],
        'authentic' => ['chinh hang', 'hang that', 'hang gia', 'authentic', 'genuine', 'fake', 'authentique', 'contrefacon', '正品', '真假'],
        'thanks' => ['cam on', 'thanks', 'thank you', 'merci', '谢谢', 'cảm ơn'],
    ];

    public function __construct(
        private readonly Shipping $shipping,
        private readonly Contact $contact,
        private readonly Tet $tet,
        private readonly UrlInterface $url,
        private readonly CollectionFactory $products,
        private readonly Visibility $visibility,
        private readonly Image $image,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    /** Topics offered as quick buttons: key => label. */
    public function chips(): array
    {
        return [
            'shipping' => (string)__('Delivery'),
            'payment' => (string)__('Payment'),
            'return' => (string)__('Returns'),
            'promo' => (string)__('Discount codes'),
            'points' => (string)__('Points and daily rewards'),
            'skin' => (string)__('Skin advice'),
            'contact' => (string)__('Talk to a person'),
        ];
    }

    /**
     * @return array{text: string, links: array<int, array{label: string, url: string}>, products: array, chips: bool}
     */
    public function reply(string $message): array
    {
        $message = trim(mb_substr($message, 0, 200));
        $topic = $this->topic($message);
        if ($topic !== null) {
            return $this->answer($topic);
        }
        $found = $message === '' ? [] : $this->search($message);
        if ($found) {
            return ['text' => (string)__('Here is what I found. Open a product to see its ingredients and how to use it.'),
                'links' => [], 'products' => $found, 'chips' => false];
        }
        return [
            'text' => (string)__('I am not sure I understood. Pick a topic below, or write the name of a product. A person is also happy to help.'),
            'links' => array_merge(
                $message === '' ? [] : [[
                    'label' => (string)__('Search the shop for "%1"', $message),
                    'url' => $this->url->getUrl('catalogsearch/result', ['_query' => ['q' => $message]]),
                ]],
                $this->contactLinks()
            ),
            'products' => [], 'chips' => true,
        ];
    }

    /** The answer for a topic button. */
    public function byTopic(string $topic): array
    {
        return $this->answer($topic);
    }

    public function topic(string $message): ?string
    {
        $text = ' ' . $this->normalize($message) . ' ';
        $best = null;
        $bestScore = 0;
        foreach (self::TOPICS as $topic => $words) {
            $score = 0;
            foreach ($words as $word) {
                $needle = $this->normalize($word);
                if ($needle !== '' && str_contains($text, str_ends_with($word, ' ') ? ' ' . $needle . ' ' : $needle)) {
                    $score += mb_strlen($needle) > 4 ? 2 : 1;
                }
            }
            if ($score > $bestScore) {
                $best = $topic;
                $bestScore = $score;
            }
        }
        return $best;
    }

    /** @return array{text: string, links: array<int, array{label: string, url: string}>, products: array, chips: bool} */
    private function answer(string $topic): array
    {
        $page = fn (string $path, string $label) => ['label' => $label, 'url' => $this->url->getUrl('', ['_direct' => $path])];
        $route = fn (string $path, string $label) => ['label' => $label, 'url' => $this->url->getUrl($path)];
        $links = [];
        $chips = true;
        switch ($topic) {
            case 'greeting':
                $text = (string)__('Hello! I am the GlowLab assistant. What would you like to know?');
                break;
            case 'shipping':
                $text = (string)__('Delivery takes 2 to 5 working days across Vietnam. The fee is %1 per order and is shown before you pay. Orders from 3,000,000 VND get 300,000 VND off or a free gift.', $this->shipping->getFee());
                $links = [$page('shipping-policy', (string)__('Delivery policy'))];
                break;
            case 'payment':
                $text = (string)__('You can pay by cash on delivery, bank transfer, e-wallet or card. The available methods are listed at checkout.');
                $links = [$page('faq', (string)__('Frequently asked questions'))];
                break;
            case 'return':
                $text = (string)__('You can return a product within 7 days of receiving it if it is unopened and in its original packaging. Message us with your order number and we will arrange the exchange or refund.');
                $links = [$page('return-policy', (string)__('Return policy'))];
                break;
            case 'warranty':
                $text = (string)__('If your order arrives broken or wrong, take photos and message us within 48 hours. GlowLab sends a replacement or refunds you, shipping included.');
                $links = [$page('warranty-policy', (string)__('Warranty policy'))] + $this->contactLinks();
                break;
            case 'promo':
                $code = $this->tet->isActive() ? $this->tet->getCoupon() : 'GLOWNEW';
                $text = $this->tet->isActive()
                    ? (string)__('Use code %1 for 8% off when you are signed in (once per customer). Orders from 3,000,000 VND also get 300,000 VND off or a free sunscreen.', $code)
                    : (string)__('Use code %1 for 5% off your first order. Orders from 3,000,000 VND also get 300,000 VND off or a free sunscreen.', $code);
                $links = [$route('checkout/cart', (string)__('Open my cart')), $page('glowlab/events', (string)__('Events'))];
                break;
            case 'points':
                $text = (string)__('You earn 1 point for every 1,000 VND of a paid order, plus points for daily check-in, the lucky wheel and inviting friends (%1 points when a friend joins). %2 points can be exchanged for a coupon.', Policy::REFERRER_BONUS, Policy::REDEEM_COST);
                $links = [$route('glowlab/points', (string)__('My points and daily rewards'))];
                break;
            case 'tracking':
                $text = (string)__('Use Order lookup with your order number and e-mail. If you have an account, open My Orders.');
                $links = [$route('sales/guest/form', (string)__('Order lookup')), $route('sales/order/history', (string)__('My Orders'))];
                break;
            case 'skin':
                $text = (string)__('Tell me your skin type in the Routine Finder and GlowLab suggests a five-step routine you can add to your cart in one click.');
                $links = [$route('glowlab/routine', (string)__('Use the Routine Finder')), $page('know-your-skin-type', (string)__('How to find your skin type'))];
                break;
            case 'contact':
                $text = (string)__('Of course. You can reach us every day from 8:00 to 20:00.');
                $links = $this->contactLinks();
                $chips = false;
                break;
            case 'hours':
                $text = (string)__('GlowLab is at 2nd floor, 18 Hoa Sen Street, Anh Duong Ward, Ho Chi Minh City, open every day from 8:00 to 20:00.');
                $links = [$route('contact', (string)__('Contact us'))];
                break;
            case 'tet':
                $text = (string)__('Order by %1 to get your gifts before Tet. The shop is closed for Tet from %2 to %3 and reopens on %4.', $this->tet->getDate('last_order'), $this->tet->getDate('closed_from'), $this->tet->getDate('closed_until'), $this->tet->getDate('reopen'));
                $links = [$page(Tet::SCHEDULE_PAGE, (string)__('Delivery schedule')), $page(Tet::GIFT_CATEGORY . '.html', (string)__('Choose Tet gifts'))];
                break;
            case 'authentic':
                $text = (string)__('Everything on GlowLab is authentic, distributed by GlowLab, with the expiry date printed on the package.');
                $links = [$page('authenticity', (string)__('Authenticity promise'))];
                break;
            default:
                $text = (string)__('You are welcome! Anything else I can help with?');
        }
        return ['text' => $text, 'links' => array_values($links), 'products' => [], 'chips' => $chips];
    }

    /** @return array<int, array{label: string, url: string}> */
    private function contactLinks(): array
    {
        return [
            ['label' => 'Zalo', 'url' => $this->contact->zaloUrl()],
            ['label' => (string)__('Call %1', $this->contact->phone()), 'url' => $this->contact->phoneLink()],
            ['label' => (string)__('Contact us'), 'url' => $this->url->getUrl('contact')],
        ];
    }

    /** @return array<int, array{name: string, url: string, image: string, price: string}> */
    private function search(string $message): array
    {
        $words = array_filter(preg_split('/\s+/u', $message) ?: [], static fn ($w) => mb_strlen($w) >= 2);
        if (!$words) {
            return [];
        }
        $collection = $this->products->create();
        $collection->addAttributeToSelect(['name', 'thumbnail', 'small_image', 'url_key'])
            ->addAttributeToFilter('status', 1)
            ->setVisibility($this->visibility->getVisibleInSearchIds())
            ->addMinimalPrice()->addFinalPrice()->addUrlRewrite()->setPageSize(3);
        $filters = [];
        foreach (array_slice($words, 0, 4) as $word) {
            $filters[] = ['attribute' => 'name', 'like' => '%' . addcslashes($word, '%_\\') . '%'];
        }
        $collection->addAttributeToFilter($filters);
        $items = [];
        foreach ($collection as $product) {
            $items[] = [
                'name' => (string)$product->getName(),
                'url' => (string)$product->getProductUrl(),
                'image' => $this->image->init($product, 'product_thumbnail_image')->getUrl(),
                'price' => $this->priceCurrency->convertAndFormat((float)($product->getFinalPrice() ?: $product->getMinimalPrice()), false),
            ];
        }
        return $items;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = str_replace(['đ', 'Đ'], 'd', $text);
        if (class_exists(\Transliterator::class)) {
            $t = \Transliterator::create('NFD; [:Nonspacing Mark:] Remove; NFC');
            if ($t) {
                $text = (string)$t->transliterate($text);
            }
        }
        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }
}

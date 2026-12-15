<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Reward\Cart;
use GlowLab\Beauty\Model\Reward\Policy;
use GlowLab\Beauty\Model\Reward\Progress;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Checkout\Model\Session;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Data for the free item picker on the cart page.
 */
class Rewards implements ArgumentInterface
{
    public function __construct(
        private readonly Session $session,
        private readonly Cart $cart,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly ImageHelper $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly Progress $progress,
        private readonly \Magento\Eav\Model\Config $eavConfig,
        private readonly \Magento\Catalog\Model\ResourceModel\Product $productResource
    ) {
    }

    public function getProgress(): ?array
    {
        return $this->progress->forQuote($this->session->getQuote());
    }

    /**
     * The five routine steps with a tick for each one that has a product in the cart.
     *
     * @return array{steps: array<int, array{label: string, done: bool}>, missing: int}|null null when no step product is in the cart
     */
    public function getRoutineGaps(): ?array
    {
        $quote = $this->session->getQuote();
        $inCart = [];
        foreach ($quote->getAllVisibleItems() as $item) {
            // The step may sit on the product itself or on the variant that was chosen.
            $ids = [(int)$item->getProductId()];
            $child = $item->getOptionByCode('simple_product');
            if ($child) {
                $ids[] = (int)$child->getValue();
            }
            foreach ($ids as $id) {
                $step = (int)$this->productResource->getAttributeRawValue($id, 'gl_routine_step', 0);
                if ($step) {
                    $inCart[$step] = true;
                }
            }
        }
        if (!$inCart) {
            return null;
        }
        $attribute = $this->eavConfig->getAttribute(\Magento\Catalog\Model\Product::ENTITY, 'gl_routine_step');
        $attribute->setStoreId((int)$this->storeManager->getStore()->getId());
        $steps = [];
        foreach ($attribute->getSource()->getAllOptions(false) as $option) {
            $steps[] = ['label' => (string)$option['label'], 'done' => isset($inCart[(int)$option['value']])];
        }
        return ['steps' => $steps, 'missing' => count(array_filter($steps, fn (array $step) => !$step['done']))];
    }

    public function getBigDiscount(): string
    {
        return $this->priceCurrency->convertAndFormat(Policy::BIG_DISCOUNT, false);
    }

    /** @return array<string, array{open: bool, left: int, missing: string, items: array}> */
    public function getGroups(): array
    {
        $quote = $this->session->getQuote();
        if (!$quote->getItemsCount()) {
            return [];
        }
        $subtotal = $this->cart->paidSubtotal($quote);
        $inCart = array_values($this->cart->rewards($quote));
        $storeId = (int)$this->storeManager->getStore()->getId();
        $groups = [];
        foreach (Policy::GROUPS as $group => $rule) {
            $items = [];
            foreach ($rule['skus'] as $sku) {
                try {
                    $product = $this->productRepository->get($sku, false, $storeId);
                } catch (NoSuchEntityException $e) {
                    continue;
                }
                if (!$product->isSaleable()) {
                    continue;
                }
                $items[] = [
                    'sku' => $sku,
                    'name' => $product->getName(),
                    'image' => $this->imageHelper->init($product, 'cart_page_product_thumbnail')->getUrl(),
                    'added' => in_array($sku, $inCart, true),
                ];
            }
            $allowed = Policy::allowed($group, $subtotal);
            $groups[$group] = [
                'open' => $allowed > 0,
                'max' => $rule['max'],
                'left' => max(0, $allowed - count(array_intersect($rule['skus'], $inCart))),
                'missing' => $this->priceCurrency->convertAndFormat(max(0, $rule['min'] - $subtotal), false),
                'items' => $items,
            ];
        }
        return $groups;
    }
}

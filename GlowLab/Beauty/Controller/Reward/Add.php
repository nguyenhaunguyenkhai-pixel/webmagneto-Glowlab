<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Reward;

use GlowLab\Beauty\Model\Reward\Cart as Rewards;
use GlowLab\Beauty\Model\Reward\Policy;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\Model\Cart;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Adds the free samples or gift the customer ticked on the cart page.
 */
class Add implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly RedirectFactory $redirectFactory,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly Cart $cart,
        private readonly Rewards $rewards,
        private readonly ManagerInterface $messageManager
    ) {
    }

    public function execute(): Redirect
    {
        $redirect = $this->redirectFactory->create()->setPath('checkout/cart');
        $wanted = array_unique(array_filter((array)$this->request->getParam('skus', []), 'is_string'));
        $quote = $this->cart->getQuote();
        if ($this->request->getParam('big') === 'discount') {
            foreach ($quote->getAllVisibleItems() as $item) {
                if (Policy::groupOf((string)$item->getSku()) === 'big') {
                    $this->cart->removeItem($item->getId());
                }
            }
            $this->cart->save();
            return $redirect;
        }
        $subtotal = $this->rewards->paidSubtotal($quote);
        $inCart = array_values($this->rewards->rewards($quote));
        $count = array_count_values(array_map([Policy::class, 'groupOf'], $inCart));

        $add = [];
        foreach ($wanted as $sku) {
            // Only SKUs on the free list are accepted, and only as many as the order allows.
            $group = Policy::groupOf($sku);
            if ($group === null || in_array($sku, $inCart, true)
                || ($count[$group] ?? 0) >= Policy::allowed($group, $subtotal)
            ) {
                continue;
            }
            $count[$group] = ($count[$group] ?? 0) + 1;
            $add[] = $sku;
        }
        if (!$add) {
            $this->messageManager->addErrorMessage((string)__('No free item was added.'));
            return $redirect;
        }
        try {
            foreach ($add as $sku) {
                $product = $this->productRepository->get($sku, false, (int)$this->storeManager->getStore()->getId());
                $this->cart->addProduct($product, ['qty' => 1]);
            }
            $this->cart->save();
            $this->messageManager->addSuccessMessage((string)__('Your free items are in the cart.'));
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $redirect;
    }
}

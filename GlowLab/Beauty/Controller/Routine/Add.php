<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Routine;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Checkout\Model\Cart;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * "Add Full Routine to Cart". The form key is validated by the framework for POST requests.
 */
class Add implements HttpPostActionInterface
{
    private const MAX_ITEMS = 5;

    public function __construct(
        private readonly RequestInterface $request,
        private readonly RedirectFactory $redirectFactory,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly Cart $cart,
        private readonly ManagerInterface $messageManager,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(): Redirect
    {
        $ids = array_unique(array_filter(array_map('intval', (array)$this->request->getParam('product_ids', []))));
        $store = $this->storeManager->getStore();
        $added = 0;

        foreach (array_slice($ids, 0, self::MAX_ITEMS) as $id) {
            try {
                $product = $this->productRepository->getById($id, false, (int)$store->getId());
                // Never trust posted IDs: only routine products sold on this website are accepted.
                if ((int)$product->getStatus() !== Status::STATUS_ENABLED
                    || $product->getTypeId() !== 'simple'
                    || !$product->getData('gl_routine_step')
                    || !in_array($store->getWebsiteId(), $product->getWebsiteIds())
                ) {
                    continue;
                }
                $this->cart->addProduct($product, ['qty' => 1]);
                $added++;
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }

        if ($added) {
            try {
                $this->cart->save();
                $this->messageManager->addSuccessMessage((string)__('%1 routine products added to your cart.', $added));
                return $this->redirectFactory->create()->setPath('checkout/cart');
            } catch (\Exception $e) {
                $this->logger->error($e->getMessage(), ['exception' => $e]);
                $this->messageManager->addErrorMessage((string)__('We could not update your cart.'));
            }
        } else {
            $this->messageManager->addErrorMessage((string)__('No product was added.'));
        }
        return $this->redirectFactory->create()->setPath('glowlab/routine');
    }
}

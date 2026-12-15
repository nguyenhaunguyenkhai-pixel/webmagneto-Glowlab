<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Reply;

use GlowLab\Beauty\Model\Replies;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * A signed-in customer answers an approved review. The framework checks the form key for POST requests.
 */
class Post implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly RedirectFactory $redirectFactory,
        private readonly Session $customerSession,
        private readonly StoreManagerInterface $storeManager,
        private readonly ManagerInterface $messageManager,
        private readonly Replies $replies
    ) {
    }

    public function execute(): Redirect
    {
        $redirect = $this->redirectFactory->create();
        if (!$this->customerSession->isLoggedIn()) {
            $this->messageManager->addErrorMessage((string)__('Please sign in to reply.'));
            return $redirect->setPath('customer/account/login');
        }
        $reviewId = (int)$this->request->getParam('review_id');
        $content = $this->replies->clean((string)$this->request->getParam('content'));
        if ($content === null) {
            $this->messageManager->addErrorMessage(
                (string)__('Write between 1 and %1 characters.', Replies::MAX_LENGTH)
            );
        } elseif (!$this->replies->isOpen($reviewId, (int)$this->storeManager->getStore()->getId())) {
            $this->messageManager->addErrorMessage((string)__('This review cannot be answered.'));
        } else {
            $customer = $this->customerSession->getCustomer();
            $initial = mb_substr(trim((string)$customer->getLastname()), 0, 1);
            $author = trim((string)$customer->getFirstname() . ($initial === '' ? '' : ' ' . $initial . '.'));
            $this->replies->add($reviewId, (int)$customer->getId(), $author, $content, false);
            $this->messageManager->addSuccessMessage((string)__('Your reply will appear after approval.'));
        }
        return $redirect->setRefererUrl();
    }
}

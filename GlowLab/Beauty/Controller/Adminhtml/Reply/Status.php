<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Adminhtml\Reply;

use GlowLab\Beauty\Model\Replies;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Controller\Result\Redirect;

/**
 * Approve or hide one reply.
 */
class Status extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'GlowLab_Beauty::replies';

    public function __construct(
        Context $context,
        private readonly Replies $replies,
        private readonly TypeListInterface $cacheTypes
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        $status = (int)$this->getRequest()->getParam('status');
        if (in_array($status, [Replies::APPROVED, Replies::HIDDEN], true)) {
            $this->replies->setStatus((int)$this->getRequest()->getParam('reply_id'), $status);
            $this->cacheTypes->cleanType('full_page');
            $this->messageManager->addSuccessMessage((string)__('The reply was updated.'));
        }
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}

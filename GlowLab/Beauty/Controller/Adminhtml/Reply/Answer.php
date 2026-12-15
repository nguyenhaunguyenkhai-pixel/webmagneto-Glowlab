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
 * The store answers a review.
 */
class Answer extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'GlowLab_Beauty::replies';
    private const STORE_NAME = 'GlowLab';

    public function __construct(
        Context $context,
        private readonly Replies $replies,
        private readonly TypeListInterface $cacheTypes
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        $reviewId = (int)$this->getRequest()->getParam('review_id');
        $content = $this->replies->clean((string)$this->getRequest()->getParam('content'));
        if ($content === null || !$this->replies->reviewExists($reviewId)) {
            $this->messageManager->addErrorMessage((string)__('Write between 1 and %1 characters.', Replies::MAX_LENGTH));
        } else {
            $this->replies->add($reviewId, null, self::STORE_NAME, $content, true);
            $this->cacheTypes->cleanType('full_page');
            $this->messageManager->addSuccessMessage((string)__('The store reply was published.'));
        }
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Groups;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/** glowlab/groups - what each customer group gets, and the sales calendar. */
class Index implements HttpGetActionInterface
{
    public function __construct(private readonly PageFactory $pageFactory)
    {
    }

    public function execute(): Page
    {
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->set((string)__('Benefits by customer group'));
        return $page;
    }
}

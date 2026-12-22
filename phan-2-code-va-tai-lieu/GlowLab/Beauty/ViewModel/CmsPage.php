<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Cms\Model\Page;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * The CMS page being shown, for templates that act on one page only.
 */
class CmsPage implements ArgumentInterface
{
    public function __construct(private readonly Page $page)
    {
    }

    public function identifier(): string
    {
        return (string)$this->page->getIdentifier();
    }
}

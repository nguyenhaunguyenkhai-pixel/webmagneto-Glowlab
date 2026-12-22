<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use Magento\Framework\Data\Tree\NodeFactory;
use Magento\Framework\UrlInterface;
use Magento\Theme\Block\Html\Topmenu;

/**
 * Adds the About, Events and Reviews pages (Beauty tips moved to the footer) after the categories in the main menu.
 */
class MenuLinks
{
    private const PAGES = ['about' => 'About us', 'events' => 'Events', 'reviews' => 'Reviews'];

    public function __construct(
        private readonly NodeFactory $nodeFactory,
        private readonly UrlInterface $url
    ) {
    }

    public function beforeGetHtml(
        Topmenu $subject,
        $outermostClass = '',
        $childrenWrapClass = '',
        $limit = 0
    ): array {
        $menu = $subject->getMenu();
        foreach (self::PAGES as $page => $label) {
            $menu->addChild($this->nodeFactory->create([
                'data' => [
                    'id' => 'glowlab-' . $page,
                    'name' => (string)__($label),
                    // No trailing slash: Luma's menu script highlights the item whose link equals the address.
                    'url' => rtrim($page === 'beauty-tips'
                        ? $this->url->getUrl('', ['_direct' => $page])
                        : $this->url->getUrl('glowlab/' . $page), '/'),
                ],
                'idField' => 'id',
                'tree' => $menu->getTree(),
                'parent' => $menu,
            ]));
        }
        return [$outermostClass, $childrenWrapClass, $limit];
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use Magento\Checkout\Block\Checkout\LayoutProcessor;

/**
 * Names the checkout address fields the way Vietnamese addresses are written, for shipping and billing forms.
 */
class VietnamAddress
{
    public function afterProcess(LayoutProcessor $subject, array $jsLayout): array
    {
        $this->rename($jsLayout);
        return $jsLayout;
    }

    private function rename(array &$node): void
    {
        if (isset($node['street']['children'][0], $node['city'])) {
            $node['street']['label'] = __('Address');
            foreach ([__('House number, street name'), __('Ward / Commune')] as $line => $text) {
                if (isset($node['street']['children'][$line])) {
                    $node['street']['children'][$line]['label'] = $text;
                    $node['street']['children'][$line]['placeholder'] = $text;
                }
            }
            $node['city']['label'] = __('Province / City');
        }
        foreach ($node as &$child) {
            if (is_array($child)) {
                $this->rename($child);
            }
        }
    }
}

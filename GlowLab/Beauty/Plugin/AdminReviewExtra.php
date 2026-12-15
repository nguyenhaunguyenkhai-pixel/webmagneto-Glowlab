<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use GlowLab\Beauty\ViewModel\ReviewExtras;
use Magento\Framework\Data\Form;
use Magento\Review\Block\Adminhtml\Edit\Form as ReviewForm;

/**
 * Shows the skin type, purchase mark and photo on the admin review page, so they can be checked before approving.
 */
class AdminReviewExtra
{
    public function __construct(private readonly ReviewExtras $extras)
    {
    }

    public function beforeSetForm(ReviewForm $subject, Form $form): array
    {
        $fieldset = $form->getElement('review_details');
        $reviewId = (int)$subject->getRequest()->getParam('id');
        if ($fieldset && $reviewId) {
            $extra = $this->extras->get($reviewId);
            $lines = [
                __('Skin type') . ': ' . ($extra['skin'] !== '' ? $subject->escapeHtml($extra['skin']) : '-'),
                __('Bought this product') . ': ' . ($extra['verified'] ? __('Yes') : __('No')),
            ];
            if ($extra['photo']) {
                $lines[] = '<a href="' . $subject->escapeUrl($extra['photo']) . '" target="_blank"><img src="'
                    . $subject->escapeUrl($extra['photo']) . '" alt="" style="max-width:240px;max-height:240px"></a>';
            }
            $fieldset->addField('glowlab_extra', 'note', [
                'label' => __('Customer details'),
                'text' => implode('<br>', $lines),
            ]);
        }
        return [$form];
    }
}

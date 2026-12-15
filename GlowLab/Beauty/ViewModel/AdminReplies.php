<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Replies;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class AdminReplies implements ArgumentInterface
{
    public function __construct(private readonly Replies $replies)
    {
    }

    public function getReplies(): array
    {
        return $this->replies->getForAdmin();
    }

    public function getReviews(): array
    {
        return $this->replies->getReviewsForAdmin();
    }

    public function getStatusLabel(int $status): string
    {
        return (string)[Replies::PENDING => __('Pending'), Replies::APPROVED => __('Approved'), Replies::HIDDEN => __('Hidden')][$status];
    }
}

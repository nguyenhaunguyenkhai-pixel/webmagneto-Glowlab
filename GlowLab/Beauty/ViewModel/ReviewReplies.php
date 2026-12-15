<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Replies;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class ReviewReplies implements ArgumentInterface
{
    public function __construct(private readonly Replies $replies)
    {
    }

    public function getReplies(int $reviewId): array
    {
        return $this->replies->getApproved($reviewId);
    }

    public function getMaxLength(): int
    {
        return Replies::MAX_LENGTH;
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use GlowLab\Beauty\Model\Reward\Progress;
use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Model\Session;

/**
 * Sends the progress bar along with the mini cart data.
 */
class MinicartMilestone
{
    public function __construct(
        private readonly Session $session,
        private readonly Progress $progress
    ) {
    }

    public function afterGetSectionData(Cart $subject, array $result): array
    {
        $result['glowlab_milestone'] = $this->progress->forQuote($this->session->getQuote());
        return $result;
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\CustomerData;

use GlowLab\Beauty\Model\Points\Daily as DailyRewards;
use Magento\Customer\CustomerData\SectionSourceInterface;
use Magento\Customer\Model\Session;

/**
 * Tells the page whether today's check-in and wheel are still waiting (for the dot on the gift icon).
 */
class Daily implements SectionSourceInterface
{
    public function __construct(private readonly Session $session, private readonly DailyRewards $daily)
    {
    }

    /** @return array<string, mixed> */
    public function getSectionData(): array
    {
        if (!$this->session->isLoggedIn()) {
            return ['logged_in' => false, 'pending' => 0];
        }
        $status = $this->daily->status((int)$this->session->getCustomerId());
        return [
            'logged_in' => true,
            'pending' => (int)!$status['checked_in'] + (int)!$status['spun'],
        ];
    }
}

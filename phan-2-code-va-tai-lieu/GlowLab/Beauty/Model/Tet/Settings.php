<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Tet;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Tet mode settings (Stores > Configuration > GlowLab > Tet) and the dates shown to customers.
 */
class Settings implements ArgumentInterface
{
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';
    public const GIFT_CATEGORY = 'qua-tet';
    public const SCHEDULE_PAGE = 'lich-giao-hang-tet';

    public function __construct(
        private readonly ScopeConfigInterface $config,
        private readonly TimezoneInterface $timezone
    ) {
    }

    public function isActive(): bool
    {
        $today = (new \DateTimeImmutable('now', new \DateTimeZone(self::TIMEZONE)))->format('Y-m-d');
        return Window::isOn(
            (bool)$this->value('enabled'),
            $today,
            (string)$this->value('start_date'),
            (string)$this->value('end_date')
        );
    }

    public function getCoupon(): string
    {
        return (string)$this->value('coupon');
    }

    /** Unix time of 00:00 on the first day of Tet, Vietnam time. */
    public function getTetTimestamp(): int
    {
        return $this->stamp('tet_date', '00:00:00');
    }

    /** Unix time when Tet mode ends, at the end of the last day. */
    public function getEndTimestamp(): int
    {
        return $this->stamp('end_date', '23:59:59');
    }

    /** Unix time when the last day to order before Tet ends (23:59:59, Vietnam time). */
    public function getLastOrderTimestamp(): int
    {
        return $this->stamp('last_order', '23:59:59');
    }

    public function getDate(string $field): string
    {
        // "closed_until" is the day before the shop reopens.
        $source = $field === 'closed_until' ? 'reopen' : $field;
        $date = new \DateTime((string)$this->value($source), new \DateTimeZone(self::TIMEZONE));
        if ($field === 'closed_until') {
            $date->modify('-1 day');
        }
        return $this->timezone->formatDate($date, \IntlDateFormatter::LONG, false);
    }

    private function stamp(string $field, string $time): int
    {
        $date = new \DateTimeImmutable($this->value($field) . ' ' . $time, new \DateTimeZone(self::TIMEZONE));
        return $date->getTimestamp();
    }

    private function value(string $field): mixed
    {
        return $this->config->getValue('glowlab/tet/' . $field, ScopeInterface::SCOPE_STORE);
    }
}

<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Assistant;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Settings implements ArgumentInterface
{
    public function __construct(
        private readonly ScopeConfigInterface $config
    ) {
    }

    public function isAvailable(): bool
    {
        return $this->config->isSetFlag('glowlab/assistant/enabled') && $this->apiKey() !== '';
    }

    public function apiKey(): string
    {
        // Already decrypted by Magento: the field declares backend_model Encrypted in config.xml.
        return trim((string)$this->config->getValue('glowlab/assistant/api_key'));
    }

    public function model(): string
    {
        return trim((string)$this->config->getValue('glowlab/assistant/model')) ?: 'claude-opus-5-5';
    }

    public function perVisitorHour(): int
    {
        return (int)$this->config->getValue('glowlab/assistant/per_visitor_hour');
    }

    public function perDay(): int
    {
        return (int)$this->config->getValue('glowlab/assistant/per_day');
    }
}

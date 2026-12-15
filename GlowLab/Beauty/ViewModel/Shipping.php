<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Flat delivery fee as the visitor sees it, so texts follow the configured price and exchange rate.
 */
class Shipping implements ArgumentInterface
{
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    public function getFee(): string
    {
        $price = (float)$this->scopeConfig->getValue('carriers/flatrate/price', ScopeInterface::SCOPE_STORE);
        return $this->priceCurrency->convertAndFormat($price, false);
    }
}

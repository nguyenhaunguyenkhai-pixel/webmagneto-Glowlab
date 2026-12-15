<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use Magento\Directory\Model\Currency;
use Magento\Framework\Locale\Format;
use Magento\Framework\App\ScopeResolverInterface;

/**
 * The dong has no minor unit: show VND amounts without decimals, server side and in JavaScript.
 */
class VndPrecision
{
    public function __construct(private readonly ScopeResolverInterface $scopeResolver)
    {
    }

    public function beforeFormatTxt(Currency $subject, $price, $options = []): array
    {
        if ($subject->getCode() === 'VND') {
            $options['precision'] = 0;
        }
        return [$price, $options];
    }

    public function afterGetPriceFormat(Format $subject, array $result, $localeCode = null, $currencyCode = null): array
    {
        $code = $currencyCode ?: $this->scopeResolver->getScope()->getCurrentCurrency()->getCode();
        if ($code === 'VND') {
            $result['precision'] = 0;
            $result['requiredPrecision'] = 0;
        }
        return $result;
    }
}

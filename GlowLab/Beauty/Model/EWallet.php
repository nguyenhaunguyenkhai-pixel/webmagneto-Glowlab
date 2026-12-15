<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model;

use Magento\Payment\Model\Method\AbstractMethod;

/**
 * E-wallet as an offline method: no money moves here; the store sends the payment details after the order.
 */
class EWallet extends AbstractMethod
{
    protected $_code = 'glowlab_ewallet';

    protected $_isOffline = true;
}

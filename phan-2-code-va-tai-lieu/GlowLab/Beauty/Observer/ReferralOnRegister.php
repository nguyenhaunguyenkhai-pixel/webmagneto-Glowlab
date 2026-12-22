<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\Model\Points\Referral;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;

/**
 * A new account created through an invite link ("?ref=GL...", kept 30 days in a cookie) pays both sides.
 */
class ReferralOnRegister implements ObserverInterface
{
    public const COOKIE = 'gl_ref';

    public function __construct(
        private readonly Referral $referral,
        private readonly CookieManagerInterface $cookies,
        private readonly CookieMetadataFactory $metadataFactory
    ) {
    }

    public function execute(Observer $observer): void
    {
        $code = (string)$this->cookies->getCookie(self::COOKIE, '');
        $customer = $observer->getEvent()->getCustomer();
        if ($code === '' || !$customer || !$customer->getId()) {
            return;
        }
        $this->referral->reward($code, (int)$customer->getId());
        $this->cookies->deleteCookie(
            self::COOKIE,
            $this->metadataFactory->createCookieMetadata()->setPath('/')
        );
    }
}

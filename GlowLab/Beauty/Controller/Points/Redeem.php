<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Points;

use GlowLab\Beauty\Model\Points\Ledger;
use GlowLab\Beauty\Model\Points\Policy;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Framework\Message\ManagerInterface;
use Magento\SalesRule\Model\CouponFactory;

/**
 * Spends 100 points on a one-use coupon.
 */
class Redeem implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly RedirectFactory $redirectFactory,
        private readonly Session $session,
        private readonly Validator $formKey,
        private readonly Ledger $ledger,
        private readonly ResourceConnection $resource,
        private readonly CouponFactory $couponFactory,
        private readonly ManagerInterface $messages
    ) {
    }

    public function execute(): Redirect
    {
        $redirect = $this->redirectFactory->create()->setPath('glowlab/points');
        if (!$this->session->isLoggedIn()) {
            return $redirect->setPath('customer/account/login');
        }
        if (!$this->formKey->validate($this->request)) {
            $this->messages->addErrorMessage((string)__('Invalid form key. Please refresh the page.'));
            return $redirect;
        }
        $customerId = (int)$this->session->getCustomerId();
        if (!Policy::canRedeem($this->ledger->balance($customerId))) {
            $this->messages->addErrorMessage((string)__('You need %1 points to redeem a coupon.', Policy::REDEEM_COST));
            return $redirect;
        }
        $db = $this->resource->getConnection();
        $ruleId = (int)$db->fetchOne(
            $db->select()->from($this->resource->getTableName('salesrule'), 'rule_id')->where('name = ?', Policy::RULE_NAME)
        );
        if (!$ruleId) {
            $this->messages->addErrorMessage((string)__('Coupons are not available right now.'));
            return $redirect;
        }
        $code = Policy::couponCode(bin2hex(random_bytes(4)));
        // The ledger line goes first: a repeated click cannot spend the same points twice.
        if (!$this->ledger->add($customerId, -Policy::REDEEM_COST, 'redeem:' . $code, null, $code)) {
            return $redirect;
        }
        $coupon = $this->couponFactory->create();
        $coupon->setRuleId($ruleId)->setCode($code)->setUsageLimit(1)->setUsagePerCustomer(1)->setType(1)
            ->setExpirationDate((new \DateTimeImmutable('+' . Policy::VOUCHER_DAYS . ' days'))->format('Y-m-d H:i:s'))
            ->setCreatedAt((new \DateTimeImmutable())->format('Y-m-d H:i:s'))
            ->save();
        $this->messages->addSuccessMessage((string)__('Your coupon is %1. Enter it in your cart.', $code));
        return $redirect;
    }
}

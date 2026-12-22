<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Points;

use GlowLab\Beauty\Model\Points\Daily;
use GlowLab\Beauty\Model\Points\Ledger;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Data\Form\FormKey\Validator;

/**
 * Daily check-in. Answers in JSON for the points page.
 */
class Checkin implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly Session $session,
        private readonly Validator $formKey,
        private readonly Daily $daily,
        private readonly Ledger $ledger
    ) {
    }

    public function execute(): Json
    {
        $result = $this->jsonFactory->create();
        if (!$this->session->isLoggedIn()) {
            return $result->setHttpResponseCode(401)->setData(['error' => (string)__('Please sign in first.')]);
        }
        if (!$this->formKey->validate($this->request)) {
            return $result->setHttpResponseCode(400)->setData(['error' => (string)__('Invalid form key. Please refresh the page.')]);
        }
        $customerId = (int)$this->session->getCustomerId();
        $done = $this->daily->checkIn($customerId);
        if ($done === null) {
            return $result->setData(['ok' => false, 'message' => (string)__('You already checked in today. Come back tomorrow.')]
                + $this->state($customerId));
        }
        $message = (string)__('Checked in: +%1 points.', $done['points']);
        if ($done['bonus']) {
            $message .= ' ' . __('7 days in a row: bonus +%1 points!', $done['bonus']);
        }
        return $result->setData(['ok' => true, 'message' => $message] + $this->state($customerId));
    }

    /** @return array<string, mixed> */
    private function state(int $customerId): array
    {
        return ['balance' => $this->ledger->balance($customerId)] + $this->daily->status($customerId);
    }
}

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
 * Lucky wheel, once a day. The server picks the slice; the page only animates it.
 */
class Spin implements HttpPostActionInterface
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
        $spin = $this->daily->spin($customerId);
        if ($spin === null) {
            return $result->setData(['ok' => false, 'message' => (string)__('You already spun today. Come back tomorrow.')]
                + $this->state($customerId));
        }
        return $result->setData([
            'ok' => true,
            'slice' => $spin['slice'],
            'points' => $spin['points'],
            'message' => (string)__('You won %1 points!', $spin['points']),
        ] + $this->state($customerId));
    }

    /** @return array<string, mixed> */
    private function state(int $customerId): array
    {
        return ['balance' => $this->ledger->balance($customerId)] + $this->daily->status($customerId);
    }
}

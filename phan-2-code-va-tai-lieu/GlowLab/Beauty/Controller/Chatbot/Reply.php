<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Chatbot;

use GlowLab\Beauty\Model\Chatbot\Brain;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;

/**
 * Answer for the built-in chatbot. A topic button sends "topic", typed text sends "q".
 */
class Reply implements HttpGetActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly Brain $brain
    ) {
    }

    public function execute(): Json
    {
        $result = $this->jsonFactory->create();
        $result->setHeader('Cache-Control', 'no-store', true);
        $topic = (string)$this->request->getParam('topic', '');
        $query = (string)$this->request->getParam('q', '');
        if ($topic !== '' && array_key_exists($topic, $this->brain->chips())) {
            return $result->setData($this->brain->byTopic($topic) + ['chipLabels' => $this->brain->chips()]);
        }
        return $result->setData($this->brain->reply($query) + ['chipLabels' => $this->brain->chips()]);
    }
}

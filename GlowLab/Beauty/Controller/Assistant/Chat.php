<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Assistant;

use Anthropic\Core\Exceptions\AuthenticationException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Exceptions\RateLimitException;
use GlowLab\Beauty\Model\Assistant\Advisor;
use GlowLab\Beauty\Model\Assistant\Catalog;
use GlowLab\Beauty\Model\Assistant\Input;
use GlowLab\Beauty\Model\Assistant\Limiter;
use GlowLab\Beauty\Model\Assistant\Settings;
use GlowLab\Beauty\ViewModel\Routine;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Session\SessionManagerInterface;
use Magento\Framework\UrlInterface;
use Psr\Log\LoggerInterface;

/**
 * POST glowlab/assistant/chat. Magento checks the form key before this runs.
 * The picture and the words are neither stored nor logged.
 */
class Chat implements HttpPostActionInterface
{
    private const LANGUAGES = ['vi' => 'Vietnamese', 'en' => 'English', 'zh' => 'Simplified Chinese', 'fr' => 'French'];

    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly Settings $settings,
        private readonly Limiter $limiter,
        private readonly Catalog $catalog,
        private readonly Advisor $advisor,
        private readonly Routine $routine,
        private readonly ResolverInterface $locale,
        private readonly UrlInterface $url,
        private readonly SessionManagerInterface $session,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(): Json
    {
        if (!$this->settings->isAvailable()) {
            return $this->error('unavailable');
        }
        try {
            $input = Input::parse((string)$this->request->getParam('payload'));
        } catch (\InvalidArgumentException $e) {
            return $this->error($e->getMessage());
        }
        if (!$this->limiter->take()) {
            return $this->error('limit');
        }
        // The call takes seconds; release the session so the visitor can keep browsing meanwhile.
        $this->session->writeClose();

        try {
            $products = $this->catalog->products();
            $language = self::LANGUAGES[substr($this->locale->getLocale(), 0, 2)] ?? 'Vietnamese';
            $answer = $this->advisor->ask(
                $this->settings->apiKey(),
                $this->settings->model(),
                $language,
                $this->catalog->describe($products),
                $input
            );
        } catch (RateLimitException $e) {
            return $this->failure('busy', $e);
        } catch (AuthenticationException | PermissionDeniedException $e) {
            return $this->failure('unavailable', $e);
        } catch (\Throwable $e) {
            return $this->failure($e->getMessage() === 'refused' ? 'refused' : 'failed', $e);
        }

        $cards = [];
        foreach (Input::knownSkus($answer['product_skus'], array_map('strval', array_keys($products))) as $sku) {
            $cards[] = $this->catalog->card($products[$sku]);
        }
        $routineUrl = null;
        foreach ($this->routine->getSkinTypes() as $type) {
            if ($type['key'] === $answer['skin_type']) {
                $routineUrl = $this->url->getUrl('glowlab/routine', ['_query' => ['skin_type' => $type['value']]]);
            }
        }
        return $this->jsonFactory->create()->setData(
            ['ok' => true, 'reply' => $answer['reply'], 'products' => $cards, 'routine_url' => $routineUrl]
        );
    }

    private function failure(string $code, \Throwable $e): Json
    {
        // Class and status only: error bodies can quote what was sent.
        $this->logger->error('GlowLab assistant: ' . get_class($e) . ' ' . $e->getCode());
        return $this->error($code);
    }

    private function error(string $code): Json
    {
        return $this->jsonFactory->create()->setData(['ok' => false, 'error' => $code]);
    }
}

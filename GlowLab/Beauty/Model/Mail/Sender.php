<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Mail;

use Magento\Framework\App\Area;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\App\Emulation;
use Magento\Store\Model\ScopeInterface;

/**
 * Sends one of the module's email templates in the language of a store view.
 */
class Sender
{
    public function __construct(
        private readonly TransportBuilder $transportBuilder,
        private readonly StateInterface $inlineTranslation,
        private readonly Emulation $emulation,
        private readonly \Magento\Framework\App\Config\ScopeConfigInterface $config
    ) {
    }

    /** @param array<string, mixed> $vars */
    public function send(string $template, int $storeId, string $email, string $name, array $vars): void
    {
        $this->emulation->startEnvironmentEmulation($storeId, Area::AREA_FRONTEND, true);
        $this->inlineTranslation->suspend();
        try {
            $this->transportBuilder
                ->setTemplateIdentifier($template)
                ->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $storeId])
                ->setTemplateVars($vars)
                ->setFromByScope(
                    $this->config->getValue('contact/email/sender_email_identity', ScopeInterface::SCOPE_STORE, $storeId) ?: 'general',
                    $storeId
                )
                ->addTo($email, $name)
                ->getTransport()
                ->sendMessage();
        } finally {
            $this->inlineTranslation->resume();
            $this->emulation->stopEnvironmentEmulation();
        }
    }
}

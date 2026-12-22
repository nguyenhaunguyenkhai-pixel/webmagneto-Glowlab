<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Shop contact details in one place: the dock, the contact page, the footer and the chatbot all read from here.
 * The Zalo number and the e-mail are invented (see docs/du-lieu-tu-dat-can-thay.md); replace them with real ones.
 */
class Contact implements ArgumentInterface
{
    public const PHONE = '1900 0000';
    public const ZALO_URL = 'https://zalo.me/0900000000';
    public const ZALO_NAME = 'GlowLab Official';
    public const EMAIL = 'hello@glowlab.example';
    public const FACEBOOK_URL = 'https://www.facebook.com/glowlab.example';
    public const INSTAGRAM_URL = 'https://www.instagram.com/glowlab.example';
    public const TIKTOK_URL = 'https://www.tiktok.com/@glowlab.example';

    public function phone(): string
    {
        return self::PHONE;
    }

    public function phoneLink(): string
    {
        return 'tel:' . preg_replace('/\D+/', '', self::PHONE);
    }

    public function zaloUrl(): string
    {
        return self::ZALO_URL;
    }

    public function zaloName(): string
    {
        return self::ZALO_NAME;
    }

    public function email(): string
    {
        return self::EMAIL;
    }

    /** @return array<string, string> */
    public function social(): array
    {
        return ['Facebook' => self::FACEBOOK_URL, 'Instagram' => self::INSTAGRAM_URL, 'TikTok' => self::TIKTOK_URL];
    }
}

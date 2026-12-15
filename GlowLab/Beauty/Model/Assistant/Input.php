<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Model\Assistant;

/**
 * Checks what the browser sent. Nothing here depends on Magento, so Test/Php can run it alone.
 */
class Input
{
    public const MAX_QUESTION = 500;
    public const MAX_ANSWER = 2000;
    public const MAX_TURNS = 12;
    private const MAX_IMAGE_BYTES = 1500000;
    private const MAX_IMAGE_SIDE = 1600;

    /**
     * @return array{image: string|null, turns: list<array{role: string, text: string}>}
     * @throws \InvalidArgumentException with a short error code as the message
     */
    public static function parse(string $json): array
    {
        $data = json_decode($json, true);
        if (!is_array($data) || !is_array($data['turns'] ?? null) || !array_is_list($data['turns'])) {
            throw new \InvalidArgumentException('bad_request');
        }
        // Words leave the site just like the picture, so nothing is sent without agreement.
        if (($data['consent'] ?? null) !== true) {
            throw new \InvalidArgumentException('consent');
        }
        $turns = $data['turns'];
        // Turns alternate user / assistant and end with the user's new one.
        if (!$turns || count($turns) > self::MAX_TURNS || count($turns) % 2 === 0) {
            throw new \InvalidArgumentException(count($turns) > self::MAX_TURNS ? 'too_long' : 'bad_request');
        }
        $clean = [];
        foreach ($turns as $index => $turn) {
            $role = $index % 2 ? 'assistant' : 'user';
            $text = is_array($turn) && is_string($turn['text'] ?? null) ? trim($turn['text']) : null;
            if ($text === null || ($turn['role'] ?? null) !== $role || !mb_check_encoding($text, 'UTF-8')) {
                throw new \InvalidArgumentException('bad_request');
            }
            if (mb_strlen($text) > ($role === 'user' ? self::MAX_QUESTION : self::MAX_ANSWER)) {
                throw new \InvalidArgumentException('too_long');
            }
            $clean[] = ['role' => $role, 'text' => $text];
        }

        $image = $data['image'] ?? null;
        if ($image !== null) {
            $image = self::jpeg($image);
        }
        // The picture can stand in for the first message; every other message needs words.
        foreach ($clean as $index => $turn) {
            if ($turn['text'] === '' && !($index === 0 && $image !== null)) {
                throw new \InvalidArgumentException('bad_request');
            }
        }
        return ['image' => $image, 'turns' => $clean];
    }

    /**
     * @return string base64 data of a JPEG of reasonable size
     */
    private static function jpeg(mixed $value): string
    {
        $prefix = 'data:image/jpeg;base64,';
        if (!is_string($value) || !str_starts_with($value, $prefix)) {
            throw new \InvalidArgumentException('bad_image');
        }
        $data = substr($value, strlen($prefix));
        $bytes = base64_decode($data, true);
        if ($bytes === false || strlen($bytes) > self::MAX_IMAGE_BYTES) {
            throw new \InvalidArgumentException('bad_image');
        }
        $size = @getimagesizefromstring($bytes);
        if (!$size || $size[2] !== IMAGETYPE_JPEG || max($size[0], $size[1]) > self::MAX_IMAGE_SIDE) {
            throw new \InvalidArgumentException('bad_image');
        }
        return $data;
    }

    /**
     * Keeps only codes the store really sells, without repeats, five at most.
     *
     * @param mixed $codes what the model answered
     * @param list<string> $known
     * @return list<string>
     */
    public static function knownSkus(mixed $codes, array $known): array
    {
        $codes = is_array($codes) ? array_filter($codes, 'is_string') : [];
        return array_slice(array_values(array_unique(array_intersect($codes, $known))), 0, 5);
    }
}

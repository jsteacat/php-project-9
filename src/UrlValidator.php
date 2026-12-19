<?php

declare(strict_types=1);

namespace App;

final class UrlValidator
{
    private const int MAX_LENGTH = 255;
    private const array ALLOWED_SCHEMES = ['http', 'https'];
    private const string ERROR_EMPTY = 'URL не должен быть пустым';
    private const string ERROR_INVALID = 'Некорректный URL';

    public function validate(string $raw): UrlValidationResult
    {
        $value = trim($raw);

        if ($value === '') {
            return UrlValidationResult::failure(self::ERROR_EMPTY);
        }

        if (mb_strlen($value) > self::MAX_LENGTH) {
            return UrlValidationResult::failure(sprintf('URL превышает %d символов', self::MAX_LENGTH));
        }

        $parts = parse_url($value);

        if ($parts === false) {
            return UrlValidationResult::failure(self::ERROR_INVALID);
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        $host = $parts['host'] ?? '';

        if (! in_array($scheme, self::ALLOWED_SCHEMES, true) || $host === '') {
            return UrlValidationResult::failure(self::ERROR_INVALID);
        }

        return UrlValidationResult::success($this->normalize($parts));
    }

    /**
     * @param array{scheme: string, host: string, port?: int} $parts
     */
    private function normalize(array $parts): string
    {
        $normalized = strtolower($parts['scheme']) . '://' . strtolower($parts['host']);

        if (! empty($parts['port'])) {
            $normalized .= ':' . $parts['port'];
        }

        return $normalized;
    }
}

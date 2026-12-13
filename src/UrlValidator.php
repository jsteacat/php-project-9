<?php

declare(strict_types=1);

namespace App;

final class UrlValidator
{
    public function validate(string $raw): array
    {
        $value = trim($raw);

        if ($value === '') {
            return ['normalized' => null, 'error' => 'URL не должен быть пустым'];
        }

        if (mb_strlen($value) > 255) {
            return ['normalized' => null, 'error' => 'URL превышает 255 символов'];
        }

        $parts = parse_url($value);

        if ($parts === false) {
            return ['normalized' => null, 'error' => 'Некорректный URL'];
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        $host = $parts['host'] ?? '';

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return ['normalized' => null, 'error' => 'Некорректный URL'];
        }

        return ['normalized' => $this->normalize($parts), 'error' => null];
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

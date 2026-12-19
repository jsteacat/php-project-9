<?php

declare(strict_types=1);

namespace App;

final readonly class UrlValidationResult
{
    private function __construct(
        public ?string $normalized,
        public ?string $error,
    ) {
    }

    public static function success(string $normalized): self
    {
        return new self($normalized, null);
    }

    public static function failure(string $error): self
    {
        return new self(null, $error);
    }
}

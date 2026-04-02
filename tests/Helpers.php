<?php

declare(strict_types=1);

namespace Tests;

use App\Interface\HttpClientInterface;
use App\Interface\LoggerInterface;

function createMockHttpClient(?string $body, ?string $error = null): HttpClientInterface
{
    return new class ($body, $error) implements HttpClientInterface {
        public function __construct(
            private readonly ?string $body,
            private readonly ?string $error,
        ) {
        }

        public function get(string $url): array
        {
            return ['body' => $this->body, 'error' => $this->error];
        }
    };
}

function createSpyLogger(): SpyLogger
{
    return new SpyLogger();
}

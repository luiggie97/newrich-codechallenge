<?php

declare(strict_types=1);

namespace App\Interface;

interface HttpClientInterface
{
    /**
     * Perform a GET request to the given URL.
     *
     * @return array{body: string|null, error: string|null}
     */
    public function get(string $url): array;
}

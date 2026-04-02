<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Interface\HttpClientInterface;

final class CurlHttpClient implements HttpClientInterface
{
    /**
     * @return array{body: string|null, error: string|null}
     */
    public function get(string $url): array
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if (!is_string($response)) {
            return ['body' => null, 'error' => $error ?: 'Unknown cURL error'];
        }

        return ['body' => $response, 'error' => null];
    }
}

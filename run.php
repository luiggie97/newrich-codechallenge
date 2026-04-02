<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Service\ApiFetcher;
use App\Infrastructure\CurlHttpClient;
use App\Infrastructure\FileLogger;

$apiUrl = $argv[1] ?? 'http://localhost:8088';

$fetcher = new ApiFetcher(
    httpClient: new CurlHttpClient(),
    logger: new FileLogger(),
    apiUrl: $apiUrl,
);

$data = $fetcher->getActiveItemNames();

echo "Active items (uppercase):" . PHP_EOL;
print_r($data);

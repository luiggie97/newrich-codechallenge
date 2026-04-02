<?php

declare(strict_types=1);

use App\Service\ApiFetcher;
use App\Interface\HttpClientInterface;
use App\Infrastructure\FileLogger;

test('full flow: fetches, filters active items, and returns uppercase names', function () {
    $apiData = [
        ['name' => 'Alice', 'active' => true],
        ['name' => 'Bob', 'active' => false],
        ['name' => 'Charlie', 'active' => true],
        ['name' => 'Diana', 'active' => true],
        ['name' => 'Eve', 'active' => false],
    ];

    $httpClient = new class ((string) json_encode($apiData)) implements HttpClientInterface {
        public function __construct(private readonly string $json)
        {
        }

        public function get(string $url): array
        {
            return ['body' => $this->json, 'error' => null];
        }
    };

    $logFile = tempnam(sys_get_temp_dir(), 'feat_test_');
    assert(is_string($logFile));

    $logger = new FileLogger($logFile);

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toHaveCount(3)
        ->and($result)->toBe(['ALICE', 'CHARLIE', 'DIANA'])
        ->and(file_get_contents($logFile))->toBeEmpty();

    unlink($logFile);
});

test('full flow: logs error and returns empty array on api failure', function () {
    $httpClient = new class () implements HttpClientInterface {
        public function get(string $url): array
        {
            return ['body' => null, 'error' => 'Timeout'];
        }
    };

    $logFile = tempnam(sys_get_temp_dir(), 'feat_test_');
    assert(is_string($logFile));

    $logger = new FileLogger($logFile);

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([])
        ->and(file_get_contents($logFile))->toContain('Error fetching data: Timeout');

    unlink($logFile);
});

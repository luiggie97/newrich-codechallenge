<?php

declare(strict_types=1);

use App\Service\ApiFetcher;
use App\Interface\HttpClientInterface;

use function Tests\createMockHttpClient;
use function Tests\createSpyLogger;

test('returns uppercase names of active items', function () {
    $json = (string) json_encode([
        ['name' => 'Alice', 'active' => true],
        ['name' => 'Bob', 'active' => false],
        ['name' => 'Charlie', 'active' => true],
        ['name' => 'Diana', 'active' => true],
        ['name' => 'Eve', 'active' => false],
    ]);

    $httpClient = createMockHttpClient($json);
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe(['ALICE', 'CHARLIE', 'DIANA'])
        ->and($logger->messages)->toBeEmpty();
});

test('returns empty array when all items are inactive', function () {
    $json = (string) json_encode([
        ['name' => 'Bob', 'active' => false],
        ['name' => 'Eve', 'active' => false],
    ]);

    $httpClient = createMockHttpClient($json);
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([]);
});

test('returns empty array and logs error on http failure', function () {
    $httpClient = createMockHttpClient(null, 'Connection refused');
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([])
        ->and($logger->messages)->toHaveCount(1)
        ->and($logger->messages[0])->toContain('Error fetching data: Connection refused');
});

test('returns empty array and logs error on invalid json', function () {
    $httpClient = createMockHttpClient('not valid json');
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([])
        ->and($logger->messages)->toHaveCount(1)
        ->and($logger->messages[0])->toBe('Error decoding JSON');
});

test('returns empty array for empty json array', function () {
    $httpClient = createMockHttpClient('[]');
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([])
        ->and($logger->messages)->toBeEmpty();
});

test('handles single active item', function () {
    $json = (string) json_encode([
        ['name' => 'Alice', 'active' => true],
    ]);

    $httpClient = createMockHttpClient($json);
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe(['ALICE']);
});

test('logs error when response is a json object instead of array', function () {
    $httpClient = createMockHttpClient('{"name": "Alice", "active": true}');
    $logger = createSpyLogger();

    $fetcher = new ApiFetcher($httpClient, $logger);
    $result = $fetcher->getActiveItemNames();

    expect($result)->toBe([])
        ->and($logger->messages[0])->toBe('Error decoding JSON');
});

test('uses custom api url when provided', function () {
    $httpClient = new class () implements HttpClientInterface {
        public ?string $capturedUrl = null;

        public function get(string $url): array
        {
            $this->capturedUrl = $url;
            return ['body' => '[]', 'error' => null];
        }
    };

    $logger = createSpyLogger();
    $fetcher = new ApiFetcher($httpClient, $logger, 'http://custom:9000');
    $fetcher->getActiveItemNames();

    expect($httpClient->capturedUrl)->toBe('http://custom:9000');
});

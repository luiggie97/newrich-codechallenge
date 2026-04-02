<?php

declare(strict_types=1);

namespace App\Service;

use App\Interface\HttpClientInterface;
use App\Interface\LoggerInterface;
use App\Dto\ApiItem;

final class ApiFetcher
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
        private readonly string $apiUrl = 'http://localhost:8000',
    ) {
    }

    /**
     * Fetch data from the API and return the uppercase names of active items.
     *
     * @return string[]
     */
    public function getActiveItemNames(): array
    {
        $response = $this->httpClient->get($this->apiUrl);

        if ($response['error'] !== null) {
            $this->logger->log('Error fetching data: ' . $response['error']);
            return [];
        }

        $items = $this->decodeResponse($response['body'] ?? '');

        if ($items === null) {
            $this->logger->log('Error decoding JSON');
            return [];
        }

        return $this->filterActiveNames($items);
    }

    /**
     * @return ApiItem[]|null
     */
    private function decodeResponse(string $body): ?array
    {
        $decoded = json_decode($body);

        if (!is_array($decoded)) {
            return null;
        }

        return array_map(
            static function (object $item): ApiItem {
                /** @var object{name: string, active: bool} $item */
                return ApiItem::fromObject($item);
            },
            $decoded,
        );
    }

    /**
     * @param ApiItem[] $items
     * @return string[]
     */
    private function filterActiveNames(array $items): array
    {
        $results = [];

        foreach ($items as $item) {
            if ($item->active) {
                $results[] = strtoupper($item->name);
            }
        }

        return $results;
    }
}

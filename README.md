# Coding Challenge - API Fetcher

Fetches items from an external API and returns the uppercase names of active items.

## How to run

```bash
# start the fake API
docker-compose up -d api

# build and install dependencies
docker-compose build challenge
docker-compose run --rm challenge composer install

# run the project
docker-compose run --rm challenge php run.php http://api:8000
```

## Tests and quality

```bash
# all at once (lint + phpstan + tests)
docker-compose run --rm challenge composer check

# or individually
docker-compose run --rm challenge composer test
docker-compose run --rm challenge composer lint
docker-compose run --rm challenge composer analyse
```

## Structure

```
src/
├── Interface/        # Contracts (HttpClient, Logger)
├── Dto/              # ApiItem (readonly DTO)
├── Infrastructure/   # Concrete implementations (cURL, filesystem)
└── Service/          # ApiFetcher - orchestrates everything

tests/
├── Feature/          # Integration tests
└── Unit/             # Unit tests (ApiFetcher, DTO, Logger)
```

## Decisions

- **Dependency injection via interfaces** - makes testing easy and allows swapping implementations without touching the service.
- **Readonly DTO** (`ApiItem`) - ensures type safety and immutability for API data.
- **No extra dependencies** - only what was already in the project (Pest, PHPStan, PHPCS).
- **Minimal Dockerfile** - just adds Composer to the base `php:8.2-cli` image.

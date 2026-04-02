<?php

declare(strict_types=1);

namespace Tests;

use App\Interface\LoggerInterface;

final class SpyLogger implements LoggerInterface
{
    /** @var string[] */
    public array $messages = [];

    public function log(string $message): void
    {
        $this->messages[] = $message;
    }
}

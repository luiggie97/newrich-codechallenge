<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Interface\LoggerInterface;

final class FileLogger implements LoggerInterface
{
    public function __construct(
        private readonly string $filePath = '/tmp/api_log.txt',
    ) {
    }

    public function log(string $message): void
    {
        file_put_contents(
            $this->filePath,
            date('c') . ' ' . $message . PHP_EOL,
            FILE_APPEND,
        );
    }
}

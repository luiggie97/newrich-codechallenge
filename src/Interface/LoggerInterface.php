<?php

declare(strict_types=1);

namespace App\Interface;

interface LoggerInterface
{
    public function log(string $message): void;
}

<?php

declare(strict_types=1);

use App\Infrastructure\FileLogger;

test('writes log message to file with timestamp', function () {
    $tempFile = tempnam(sys_get_temp_dir(), 'log_test_');
    assert(is_string($tempFile));

    $logger = new FileLogger($tempFile);
    $logger->log('Test message');

    $contents = (string) file_get_contents($tempFile);

    expect($contents)->toContain('Test message')
        ->and($contents)->toMatch('/^\d{4}-\d{2}-\d{2}T/');

    unlink($tempFile);
});

test('appends multiple log entries', function () {
    $tempFile = tempnam(sys_get_temp_dir(), 'log_test_');
    assert(is_string($tempFile));

    $logger = new FileLogger($tempFile);
    $logger->log('First message');
    $logger->log('Second message');

    $contents = (string) file_get_contents($tempFile);
    $lines = array_filter(explode(PHP_EOL, $contents));

    expect($lines)->toHaveCount(2)
        ->and($contents)->toContain('First message')
        ->and($contents)->toContain('Second message');

    unlink($tempFile);
});

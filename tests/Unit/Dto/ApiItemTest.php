<?php

declare(strict_types=1);

use App\Dto\ApiItem;

test('can be constructed with name and active status', function () {
    $item = new ApiItem(name: 'Alice', active: true);

    expect($item->name)->toBe('Alice')
        ->and($item->active)->toBeTrue();
});

test('can be created from an object', function () {
    $data = (object) ['name' => 'Bob', 'active' => false];

    $item = ApiItem::fromObject($data);

    expect($item->name)->toBe('Bob')
        ->and($item->active)->toBeFalse();
});

test('is immutable', function () {
    $item = new ApiItem(name: 'Charlie', active: true);

    expect($item)->toBeInstanceOf(ApiItem::class);

    $reflection = new ReflectionClass($item);
    expect($reflection->isReadOnly())->toBeTrue();
});

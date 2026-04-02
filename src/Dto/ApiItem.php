<?php

declare(strict_types=1);

namespace App\Dto;

final readonly class ApiItem
{
    public function __construct(
        public string $name,
        public bool $active,
    ) {
    }

    /**
     * @param object{name: string, active: bool} $data
     */
    public static function fromObject(object $data): self
    {
        return new self(
            name: $data->name,
            active: $data->active,
        );
    }
}

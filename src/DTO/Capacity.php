<?php

namespace InterWorks\PowerBI\DTO;

use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Traits\Responses\HasResponse;

class Capacity implements WithResponse
{
    use HasResponse;

    /**
     * @param  array<int, string>  $admins
     */
    public function __construct(
        public readonly string $id,
        public readonly string $displayName,
        public readonly string $sku,
        public readonly string $state,
        public readonly ?string $region,
        public readonly array $admins,
    ) {}

    /**
     * Create a Capacity from an array
     *
     * @param  array{
     *    id: string,
     *    displayName: string,
     *    sku: string,
     *    state: string,
     *    region?: string|null,
     *    admins?: array<int, string>|null
     * } $item
     */
    public static function fromItem(array $item): self
    {
        return new self(
            id: $item['id'],
            displayName: $item['displayName'],
            sku: $item['sku'],
            state: $item['state'],
            region: $item['region'] ?? null,
            admins: $item['admins'] ?? [],
        );
    }
}

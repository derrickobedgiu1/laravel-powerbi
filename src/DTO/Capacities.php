<?php

namespace InterWorks\PowerBI\DTO;

use Illuminate\Support\Collection;
use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Traits\Responses\HasResponse;

class Capacities implements WithResponse
{
    use HasResponse;

    /**
     * Constructor
     *
     * @param  Collection<int, Capacity>  $capacities
     */
    public function __construct(
        public readonly Collection $capacities,
    ) {}

    /**
     * Create a Capacities collection from an array
     *
     * @param  array<int, array{
     *    id: string,
     *    displayName: string,
     *    sku: string,
     *    state: string,
     *    region?: string|null
     * }> $data
     */
    public static function fromArray(array $data): self
    {
        $capacities = collect($data)->map(function ($item) {
            return Capacity::fromItem($item);
        });

        return new self($capacities);
    }
}

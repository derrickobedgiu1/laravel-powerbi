<?php

namespace InterWorks\PowerBI\Requests\Capacities;

use InterWorks\PowerBI\DTO\Capacities;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetCapacities extends Request
{
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::GET;

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return '/capacities';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        $data = $response->json();

        // @phpstan-ignore argument.type
        $capacities = Capacities::fromArray($data['value']);

        return $capacities;
    }
}

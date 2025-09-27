<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class StationData extends Data
{
    public function __construct(
        public string $id,
        public StationPropertiesData $properties,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            id: $data['id'],
            properties: StationPropertiesData::fromApiResponse($data['properties']),
        );
    }
}

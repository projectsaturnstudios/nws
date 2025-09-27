<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class AlertData extends Data
{
    public function __construct(
        public string $id,
        public AlertPropertiesData $properties,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            id: $data['id'],
            properties: AlertPropertiesData::fromApiResponse($data['properties']),
        );
    }
}

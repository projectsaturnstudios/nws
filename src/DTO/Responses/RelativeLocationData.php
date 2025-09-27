<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class RelativeLocationData extends Data
{
    public function __construct(
        public string $city,
        public string $state,
        public QuantitativeValueData $distance,
        public QuantitativeValueData $bearing,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            city: $data['properties']['city'],
            state: $data['properties']['state'],
            distance: QuantitativeValueData::fromApiResponse($data['properties']['distance']),
            bearing: QuantitativeValueData::fromApiResponse($data['properties']['bearing']),
        );
    }
}

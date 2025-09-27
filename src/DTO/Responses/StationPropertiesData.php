<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class StationPropertiesData extends Data
{
    public function __construct(
        public string $stationIdentifier,
        public string $name,
        public string $timeZone,
        public ?QuantitativeValueData $elevation = null,
        public ?string $provider = null,
        public ?string $subProvider = null,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            stationIdentifier: $data['stationIdentifier'],
            name: $data['name'],
            timeZone: $data['timeZone'],
            elevation: isset($data['elevation']) ? QuantitativeValueData::fromApiResponse($data['elevation']) : null,
            provider: $data['provider'] ?? null,
            subProvider: $data['subProvider'] ?? null,
        );
    }
}

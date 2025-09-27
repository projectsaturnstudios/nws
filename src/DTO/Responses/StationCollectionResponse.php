<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class StationCollectionResponse extends Data
{
    public function __construct(
        /** @var StationData[] */
        public DataCollection $features,
        public array $observationStations = [],
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            features: StationData::collect($data['features'], DataCollection::class),
            observationStations: $data['observationStations'] ?? [],
        );
    }
}

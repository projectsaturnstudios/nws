<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class AlertGeocodeData extends Data
{
    public function __construct(
        public array $FIPS6 = [],
        public array $UGC = [],
        public array $VTEC = [],
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            FIPS6: $data['FIPS6'] ?? [],
            UGC: $data['UGC'] ?? [],
            VTEC: $data['VTEC'] ?? [],
        );
    }
}

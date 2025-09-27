<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class AlertCollectionResponse extends Data
{
    public function __construct(
        public string $title,
        public string $updated,
        /** @var AlertData[] */
        public DataCollection $features,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            title: $data['title'],
            updated: $data['updated'],
            features: AlertData::collect($data['features'], DataCollection::class),
        );
    }

    public function getActiveAlerts(): DataCollection
    {
        return $this->features->filter(function (AlertData $alert) {
            return $alert->properties->status === 'Actual';
        });
    }

    public function getSevereAlerts(): DataCollection
    {
        return $this->features->filter(function (AlertData $alert) {
            return in_array($alert->properties->severity, ['Extreme', 'Severe']);
        });
    }
}


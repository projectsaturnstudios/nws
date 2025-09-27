<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class AlertPropertiesData extends Data
{
    public function __construct(
        public string $id,
        public string $areaDesc,
        public AlertGeocodeData $geocode,
        public array $affectedZones,
        public string $sent,
        public string $effective,
        public ?string $onset,
        public string $expires,
        public ?string $ends,
        public string $status,
        public string $messageType,
        public string $category,
        public string $severity,
        public string $certainty,
        public string $urgency,
        public string $event,
        public string $sender,
        public string $senderName,
        public ?string $headline,
        public string $description,
        public ?string $instruction,
        public ?string $response,
        public array $parameters = [],
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            id: $data['id'],
            areaDesc: $data['areaDesc'],
            geocode: AlertGeocodeData::fromApiResponse($data['geocode']),
            affectedZones: $data['affectedZones'] ?? [],
            sent: $data['sent'],
            effective: $data['effective'],
            onset: $data['onset'] ?? null,
            expires: $data['expires'],
            ends: $data['ends'] ?? null,
            status: $data['status'],
            messageType: $data['messageType'],
            category: $data['category'],
            severity: $data['severity'],
            certainty: $data['certainty'],
            urgency: $data['urgency'],
            event: $data['event'],
            sender: $data['sender'],
            senderName: $data['senderName'],
            headline: $data['headline'] ?? null,
            description: $data['description'],
            instruction: $data['instruction'] ?? null,
            response: $data['response'] ?? null,
            parameters: $data['parameters'] ?? [],
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'Actual' && 
               strtotime($this->effective) <= time() && 
               strtotime($this->expires) > time();
    }
}

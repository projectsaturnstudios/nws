<?php

namespace ProjectSaturnStudios\NWS\DTO\Requests;

use Spatie\LaravelData\Data;

class LocationRequest extends Data
{
    public function __construct(
        public float $latitude,
        public float $longitude,
    ) {}

    public static function fromCoordinates(float $latitude, float $longitude): self
    {
        return new self($latitude, $longitude);
    }

    public static function fromAddress(string $address): self
    {
        // This would integrate with a geocoding service
        // For now, we'll throw an exception to indicate it needs implementation
        throw new \BadMethodCallException('Address geocoding not yet implemented. Use fromCoordinates() instead.');
    }

    public function toUrlPath(): string
    {
        return "{$this->latitude},{$this->longitude}";
    }

    public function validateCoordinates(): void
    {
        if ($this->latitude < -90 || $this->latitude > 90) {
            throw new \InvalidArgumentException('Latitude must be between -90 and 90 degrees');
        }

        if ($this->longitude < -180 || $this->longitude > 180) {
            throw new \InvalidArgumentException('Longitude must be between -180 and 180 degrees');
        }
    }
}

<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class ObservationResponse extends Data
{
    public function __construct(
        public string $id,
        public string $station,
        public string $timestamp,
        public string $textDescription,
        public ?QuantitativeValueData $temperature,
        public ?QuantitativeValueData $dewpoint,
        public ?QuantitativeValueData $windDirection,
        public ?QuantitativeValueData $windSpeed,
        public ?QuantitativeValueData $windGust,
        public ?QuantitativeValueData $barometricPressure,
        public ?QuantitativeValueData $seaLevelPressure,
        public ?QuantitativeValueData $visibility,
        public ?QuantitativeValueData $relativeHumidity,
        public ?QuantitativeValueData $windChill,
        public ?QuantitativeValueData $heatIndex,
        public array $presentWeather = [],
        public ?array $cloudLayers = null,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        $properties = $data['properties'];
        
        return new self(
            id: $data['id'],
            station: $properties['station'],
            timestamp: $properties['timestamp'],
            textDescription: $properties['textDescription'],
            temperature: isset($properties['temperature']) 
                ? QuantitativeValueData::fromApiResponse($properties['temperature']) 
                : null,
            dewpoint: isset($properties['dewpoint']) 
                ? QuantitativeValueData::fromApiResponse($properties['dewpoint']) 
                : null,
            windDirection: isset($properties['windDirection']) 
                ? QuantitativeValueData::fromApiResponse($properties['windDirection']) 
                : null,
            windSpeed: isset($properties['windSpeed']) 
                ? QuantitativeValueData::fromApiResponse($properties['windSpeed']) 
                : null,
            windGust: isset($properties['windGust']) 
                ? QuantitativeValueData::fromApiResponse($properties['windGust']) 
                : null,
            barometricPressure: isset($properties['barometricPressure']) 
                ? QuantitativeValueData::fromApiResponse($properties['barometricPressure']) 
                : null,
            seaLevelPressure: isset($properties['seaLevelPressure']) 
                ? QuantitativeValueData::fromApiResponse($properties['seaLevelPressure']) 
                : null,
            visibility: isset($properties['visibility']) 
                ? QuantitativeValueData::fromApiResponse($properties['visibility']) 
                : null,
            relativeHumidity: isset($properties['relativeHumidity']) 
                ? QuantitativeValueData::fromApiResponse($properties['relativeHumidity']) 
                : null,
            windChill: isset($properties['windChill']) 
                ? QuantitativeValueData::fromApiResponse($properties['windChill']) 
                : null,
            heatIndex: isset($properties['heatIndex']) 
                ? QuantitativeValueData::fromApiResponse($properties['heatIndex']) 
                : null,
            presentWeather: $properties['presentWeather'] ?? [],
            cloudLayers: $properties['cloudLayers'] ?? null,
        );
    }

    public function hasTemperature(): bool
    {
        return $this->temperature !== null && $this->temperature->value !== null;
    }

    public function getTemperatureInFahrenheit(): ?float
    {
        if (!$this->hasTemperature()) {
            return null;
        }

        // Convert from Celsius to Fahrenheit if needed
        if (str_contains($this->temperature->unitCode, 'celsius')) {
            return ($this->temperature->value * 9/5) + 32;
        }

        return $this->temperature->value;
    }

    public function getTemperatureInCelsius(): ?float
    {
        if (!$this->hasTemperature()) {
            return null;
        }

        // Convert from Fahrenheit to Celsius if needed
        if (str_contains($this->temperature->unitCode, 'fahrenheit')) {
            return ($this->temperature->value - 32) * 5/9;
        }

        return $this->temperature->value;
    }
}


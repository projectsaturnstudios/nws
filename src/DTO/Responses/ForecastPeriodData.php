<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class ForecastPeriodData extends Data
{
    public function __construct(
        public int $number,
        public string $name,
        public string $startTime,
        public string $endTime,
        public bool $isDaytime,
        public int $temperature,
        public string $temperatureUnit,
        public ?string $temperatureTrend,
        public ?QuantitativeValueData $probabilityOfPrecipitation,
        public ?QuantitativeValueData $dewpoint,
        public ?QuantitativeValueData $relativeHumidity,
        public string $windSpeed,
        public string $windDirection,
        public ?string $icon,
        public string $shortForecast,
        public string $detailedForecast,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            number: $data['number'],
            name: $data['name'],
            startTime: $data['startTime'],
            endTime: $data['endTime'],
            isDaytime: $data['isDaytime'],
            temperature: $data['temperature'],
            temperatureUnit: $data['temperatureUnit'],
            temperatureTrend: $data['temperatureTrend'] ?? null,
            probabilityOfPrecipitation: isset($data['probabilityOfPrecipitation']) 
                ? QuantitativeValueData::fromApiResponse($data['probabilityOfPrecipitation']) 
                : null,
            dewpoint: isset($data['dewpoint']) 
                ? QuantitativeValueData::fromApiResponse($data['dewpoint']) 
                : null,
            relativeHumidity: isset($data['relativeHumidity']) 
                ? QuantitativeValueData::fromApiResponse($data['relativeHumidity']) 
                : null,
            windSpeed: $data['windSpeed'],
            windDirection: $data['windDirection'],
            icon: $data['icon'] ?? null,
            shortForecast: $data['shortForecast'],
            detailedForecast: $data['detailedForecast'],
        );
    }
}

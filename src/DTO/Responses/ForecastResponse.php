<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class ForecastResponse extends Data
{
    public function __construct(
        public string $units,
        public string $forecastGenerator,
        public string $generatedAt,
        public string $updateTime,
        public string $validTimes,
        public QuantitativeValueData $elevation,
        /** @var ForecastPeriodData[] */
        public DataCollection $periods,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        // Accept either raw API feature with properties or flattened array (defensive)
        $properties = $data['properties'] ?? $data;

        // Minimal guards to avoid undefined index on replays
        $units = $properties['units'] ?? 'us';
        $forecastGenerator = $properties['forecastGenerator'] ?? '';
        $generatedAt = $properties['generatedAt'] ?? '';
        $updateTime = $properties['updateTime'] ?? '';
        $validTimes = $properties['validTimes'] ?? '';
        $elevation = isset($properties['elevation']) && is_array($properties['elevation'])
            ? QuantitativeValueData::fromApiResponse($properties['elevation'])
            : new QuantitativeValueData(null, null, null);
        $periodsData = $properties['periods'] ?? [];

        return new self(
            units: $units,
            forecastGenerator: $forecastGenerator,
            generatedAt: $generatedAt,
            updateTime: $updateTime,
            validTimes: $validTimes,
            elevation: $elevation,
            periods: ForecastPeriodData::collect($periodsData, DataCollection::class),
        );
    }

    public function getCurrentPeriod(): ?ForecastPeriodData
    {
        return $this->periods->first();
    }

    public function getTodaysPeriods(): DataCollection
    {
        $today = now()->format('Y-m-d');
        
        return $this->periods->filter(function (ForecastPeriodData $period) use ($today) {
            return str_starts_with($period->startTime, $today);
        });
    }
}


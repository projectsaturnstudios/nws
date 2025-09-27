<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class PointResponse extends Data
{
    public function __construct(
        public string $id,
        public string $cwa,
        public string $forecastOffice,
        public string $gridId,
        public int $gridX,
        public int $gridY,
        public string $forecast,
        public string $forecastHourly,
        public string $forecastGridData,
        public string $observationStations,
        public RelativeLocationData $relativeLocation,
        public string $forecastZone,
        public string $county,
        public string $fireWeatherZone,
        public string $timeZone,
        public string $radarStation,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        // Accept either raw API feature with properties or flattened array (defensive)
        $properties = $data['properties'] ?? $data;
        
        return new self(
            id: $data['id'] ?? '',
            cwa: $properties['cwa'] ?? '',
            forecastOffice: $properties['forecastOffice'] ?? '',
            gridId: $properties['gridId'] ?? '',
            gridX: (int) ($properties['gridX'] ?? 0),
            gridY: (int) ($properties['gridY'] ?? 0),
            forecast: $properties['forecast'] ?? '',
            forecastHourly: $properties['forecastHourly'] ?? '',
            forecastGridData: $properties['forecastGridData'] ?? '',
            observationStations: $properties['observationStations'] ?? '',
            relativeLocation: isset($properties['relativeLocation']) && is_array($properties['relativeLocation'])
                ? RelativeLocationData::fromApiResponse($properties['relativeLocation'])
                : new RelativeLocationData('', '', new QuantitativeValueData(null, null, null), new QuantitativeValueData(null, null, null)),
            forecastZone: $properties['forecastZone'] ?? '',
            county: $properties['county'] ?? '',
            fireWeatherZone: $properties['fireWeatherZone'] ?? '',
            timeZone: $properties['timeZone'] ?? '',
            radarStation: $properties['radarStation'] ?? '',
        );
    }

    public function getGridCoordinates(): array
    {
        return [
            'office' => $this->gridId,
            'x' => $this->gridX,
            'y' => $this->gridY,
        ];
    }
}

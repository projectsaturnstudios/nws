<?php

namespace ProjectSaturnStudios\NWS;

use ProjectSaturnStudios\NWS\DTO\Requests\LocationRequest;
use ProjectSaturnStudios\NWS\DTO\Requests\ForecastRequest;
use ProjectSaturnStudios\NWS\DTO\Requests\AlertsRequest;
use ProjectSaturnStudios\NWS\DTO\Responses\PointResponse;
use ProjectSaturnStudios\NWS\DTO\Responses\ForecastResponse;
use ProjectSaturnStudios\NWS\DTO\Responses\AlertCollectionResponse;
use ProjectSaturnStudios\NWS\Actions\API\GetPointAction;
use ProjectSaturnStudios\NWS\Actions\API\GetForecastAction;
use ProjectSaturnStudios\NWS\Actions\API\GetAlertsAction;

class NationalWeatherService
{
    private ?LocationRequest $location = null;
    private ?string $units = null;
    private array $featureFlags = [];

    public function __construct()
    {
        $this->units = config('nws.units.default', 'us');
        $this->featureFlags = array_keys(array_filter(config('nws.features', [])));
    }

    /**
     * Set the location for weather requests
     */
    public function location(float $latitude, float $longitude): self
    {
        $this->location = LocationRequest::fromCoordinates($latitude, $longitude);
        return $this;
    }

    /**
     * Set the location using an address (requires geocoding implementation)
     */
    public function address(string $address): self
    {
        $this->location = LocationRequest::fromAddress($address);
        return $this;
    }

    /**
     * Set the units for textual forecasts
     */
    public function units(string $units): self
    {
        $this->units = $units;
        return $this;
    }

    /**
     * Enable specific feature flags
     */
    public function withFeatureFlags(array $flags): self
    {
        $this->featureFlags = array_merge($this->featureFlags, $flags);
        return $this;
    }

    /**
     * Get point information for coordinates
     */
    public function getPoint(?LocationRequest $location = null): PointResponse
    {
        $locationRequest = $location ?? $this->getLocationOrDefault();
        
        return GetPointAction::run($locationRequest);
    }

    /**
     * Get current weather conditions and forecast
     */
    public function getCurrentWeather(?LocationRequest $location = null): ForecastResponse
    {
        return $this->getForecast($location);
    }

    /**
     * Get 7-day forecast
     */
    public function getForecast(?LocationRequest $location = null): ForecastResponse
    {
        $locationRequest = $location ?? $this->getLocationOrDefault();
        $point = $this->getPoint($locationRequest);
        
        $forecastRequest = ForecastRequest::fromGridpoint(
            $point->gridId,
            $point->gridX,
            $point->gridY
        )
        ->withUnits($this->units)
        ->withFeatureFlags($this->featureFlags);

        return GetForecastAction::run($forecastRequest, false);
    }

    /**
     * Get hourly forecast
     */
    public function getHourlyForecast(?LocationRequest $location = null): ForecastResponse
    {
        $locationRequest = $location ?? $this->getLocationOrDefault();
        $point = $this->getPoint($locationRequest);
        
        $forecastRequest = ForecastRequest::fromGridpoint(
            $point->gridId,
            $point->gridX,
            $point->gridY
        )
        ->withUnits($this->units)
        ->withFeatureFlags($this->featureFlags);

        return GetForecastAction::run($forecastRequest, true);
    }

    /**
     * Get active weather alerts for an area
     */
    public function getAlerts(?string $area = null, ?LocationRequest $location = null): AlertCollectionResponse
    {
        if ($area) {
            $alertsRequest = AlertsRequest::forArea($area);
        } elseif ($location) {
            $alertsRequest = AlertsRequest::forPoint($location->latitude, $location->longitude);
        } elseif ($this->location) {
            $alertsRequest = AlertsRequest::forPoint($this->location->latitude, $this->location->longitude);
        } else {
            throw new \InvalidArgumentException('Must provide either area code or location for alerts');
        }

        return GetAlertsAction::run($alertsRequest);
    }

    /**
     * Get alerts for a specific state/area
     */
    public function getAlertsForArea(string $area): AlertCollectionResponse
    {
        return GetAlertsAction::run(AlertsRequest::forArea($area));
    }

    /**
     * Get alerts for a specific zone
     */
    public function getAlertsForZone(string $zone): AlertCollectionResponse
    {
        return GetAlertsAction::run(AlertsRequest::forZone($zone));
    }

    /**
     * Get alerts for a specific region
     */
    public function getAlertsForRegion(string $region): AlertCollectionResponse
    {
        return GetAlertsAction::run(AlertsRequest::forRegion($region));
    }

    /**
     * Create a new builder instance
     */
    public static function make(): self
    {
        return new self();
    }

    /**
     * Create a builder with location pre-set
     */
    public static function for(float $latitude, float $longitude): self
    {
        return (new self())->location($latitude, $longitude);
    }

    /**
     * Create a builder for Tampa (your location!)
     */
    public static function forTampa(): self
    {
        return self::for(27.9506, -82.4572);
    }

    /**
     * Get the current location or use default from config
     */
    private function getLocationOrDefault(): LocationRequest
    {
        if ($this->location) {
            return $this->location;
        }

        $defaultLat = config('nws.locations.default.latitude');
        $defaultLon = config('nws.locations.default.longitude');

        if ($defaultLat && $defaultLon) {
            return LocationRequest::fromCoordinates($defaultLat, $defaultLon);
        }

        throw new \InvalidArgumentException('No location specified and no default location configured');
    }
}

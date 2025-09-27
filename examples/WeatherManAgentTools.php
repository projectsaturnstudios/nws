<?php

/**
 * Example tool implementations for the WeatherMan Agent
 * 
 * These examples show how to use the Laravel NWS package to create
 * tools that your WeatherMan agent can use to interact with weather data.
 */

use ProjectSaturnStudios\NWS\Support\Facades\NWS;
use ProjectSaturnStudios\NWS\DTO\Requests\LocationRequest;

/**
 * Get current weather conditions for a location
 */
function getCurrentWeather(float $latitude, float $longitude): array
{
    try {
        $weather = NWS::location($latitude, $longitude)->getCurrentWeather();
        $current = $weather->getCurrentPeriod();
        
        return [
            'success' => true,
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'current_conditions' => [
                'temperature' => $current->temperature,
                'temperature_unit' => $current->temperatureUnit,
                'conditions' => $current->shortForecast,
                'detailed_forecast' => $current->detailedForecast,
                'wind_speed' => $current->windSpeed,
                'wind_direction' => $current->windDirection,
                'precipitation_chance' => $current->probabilityOfPrecipitation?->value,
                'is_daytime' => $current->isDaytime,
            ],
            'generated_at' => $weather->generatedAt,
            'updated_at' => $weather->updateTime,
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/**
 * Get 7-day weather forecast for a location
 */
function getWeatherForecast(float $latitude, float $longitude, int $days = 7): array
{
    try {
        $forecast = NWS::location($latitude, $longitude)->getForecast();
        
        $periods = $forecast->periods->take($days * 2)->map(function ($period) {
            return [
                'period_name' => $period->name,
                'start_time' => $period->startTime,
                'end_time' => $period->endTime,
                'is_daytime' => $period->isDaytime,
                'temperature' => $period->temperature,
                'temperature_unit' => $period->temperatureUnit,
                'short_forecast' => $period->shortForecast,
                'detailed_forecast' => $period->detailedForecast,
                'wind_speed' => $period->windSpeed,
                'wind_direction' => $period->windDirection,
                'precipitation_chance' => $period->probabilityOfPrecipitation?->value,
            ];
        });
        
        return [
            'success' => true,
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'forecast_periods' => $periods->toArray(),
            'generated_at' => $forecast->generatedAt,
            'updated_at' => $forecast->updateTime,
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/**
 * Get hourly weather forecast for next 24 hours
 */
function getHourlyForecast(float $latitude, float $longitude, int $hours = 24): array
{
    try {
        $forecast = NWS::location($latitude, $longitude)->getHourlyForecast();
        
        $periods = $forecast->periods->take($hours)->map(function ($period) {
            return [
                'start_time' => $period->startTime,
                'temperature' => $period->temperature,
                'temperature_unit' => $period->temperatureUnit,
                'conditions' => $period->shortForecast,
                'wind_speed' => $period->windSpeed,
                'wind_direction' => $period->windDirection,
                'precipitation_chance' => $period->probabilityOfPrecipitation?->value,
                'relative_humidity' => $period->relativeHumidity?->value,
                'dewpoint' => $period->dewpoint?->value,
            ];
        });
        
        return [
            'success' => true,
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'hourly_forecast' => $periods->toArray(),
            'generated_at' => $forecast->generatedAt,
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/**
 * Get active weather alerts for a location or area
 */
function getWeatherAlerts(?string $area = null, ?float $latitude = null, ?float $longitude = null): array
{
    try {
        if ($area) {
            $alerts = NWS::getAlertsForArea($area);
        } elseif ($latitude && $longitude) {
            $alerts = NWS::location($latitude, $longitude)->getAlerts();
        } else {
            throw new \InvalidArgumentException('Must provide either area code or coordinates');
        }
        
        $activeAlerts = $alerts->getActiveAlerts()->map(function ($alert) {
            return [
                'id' => $alert->id,
                'event' => $alert->properties->event,
                'headline' => $alert->properties->headline,
                'description' => $alert->properties->description,
                'instruction' => $alert->properties->instruction,
                'severity' => $alert->properties->severity,
                'urgency' => $alert->properties->urgency,
                'certainty' => $alert->properties->certainty,
                'area_description' => $alert->properties->areaDesc,
                'effective' => $alert->properties->effective,
                'expires' => $alert->properties->expires,
                'sender_name' => $alert->properties->senderName,
                'is_severe' => $alert->properties->isSevere(),
                'is_urgent' => $alert->properties->isUrgent(),
            ];
        });
        
        return [
            'success' => true,
            'alert_count' => $activeAlerts->count(),
            'alerts' => $activeAlerts->toArray(),
            'updated' => $alerts->updated,
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/**
 * Get weather alerts specifically for Florida (your state!)
 */
function getFloridaWeatherAlerts(): array
{
    return getWeatherAlerts('FL');
}

/**
 * Get weather for Tampa (your city!)
 */
function getTampaWeather(): array
{
    return getCurrentWeather(27.9506, -82.4572);
}

/**
 * Check if there are any severe weather alerts for a location
 */
function hasSevereWeatherAlerts(float $latitude, float $longitude): array
{
    try {
        $alerts = NWS::location($latitude, $longitude)->getAlerts();
        $severeAlerts = $alerts->getSevereAlerts();
        
        return [
            'success' => true,
            'has_severe_alerts' => $severeAlerts->count() > 0,
            'severe_alert_count' => $severeAlerts->count(),
            'total_alert_count' => $alerts->features->count(),
            'severe_alerts' => $severeAlerts->map(function ($alert) {
                return [
                    'event' => $alert->properties->event,
                    'severity' => $alert->properties->severity,
                    'urgency' => $alert->properties->urgency,
                    'headline' => $alert->properties->headline,
                    'expires' => $alert->properties->expires,
                ];
            })->toArray(),
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/**
 * Get comprehensive weather summary for a location
 */
function getWeatherSummary(float $latitude, float $longitude): array
{
    try {
        // Get current conditions
        $current = getCurrentWeather($latitude, $longitude);
        
        // Get forecast
        $forecast = getWeatherForecast($latitude, $longitude, 3); // 3 days
        
        // Get alerts
        $alerts = getWeatherAlerts(null, $latitude, $longitude);
        
        return [
            'success' => true,
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'current_weather' => $current['current_conditions'] ?? null,
            'forecast_summary' => array_slice($forecast['forecast_periods'] ?? [], 0, 6), // Next 3 days
            'alerts_summary' => [
                'has_alerts' => ($alerts['alert_count'] ?? 0) > 0,
                'alert_count' => $alerts['alert_count'] ?? 0,
                'severe_alerts' => array_filter($alerts['alerts'] ?? [], fn($alert) => $alert['is_severe']),
            ],
            'generated_at' => now()->toISOString(),
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

/*
 * Example usage in your WeatherMan Agent:
 * 
 * // Register these as tools/functions that your agent can call
 * $agent->addTool('get_current_weather', 'getCurrentWeather');
 * $agent->addTool('get_weather_forecast', 'getWeatherForecast');
 * $agent->addTool('get_weather_alerts', 'getWeatherAlerts');
 * $agent->addTool('get_tampa_weather', 'getTampaWeather');
 * $agent->addTool('get_weather_summary', 'getWeatherSummary');
 * 
 * // Your agent can then use natural language to call these:
 * // "What's the weather like in Tampa?" -> calls getTampaWeather()
 * // "Are there any severe weather alerts for Miami?" -> calls hasSevereWeatherAlerts(25.7617, -80.1918)
 * // "Give me a 7-day forecast for Orlando" -> calls getWeatherForecast(28.5383, -81.3792)
 */







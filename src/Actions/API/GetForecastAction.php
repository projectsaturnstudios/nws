<?php

namespace ProjectSaturnStudios\NWS\Actions\API;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;
use ProjectSaturnStudios\NWS\DTO\Requests\ForecastRequest;
use ProjectSaturnStudios\NWS\DTO\Responses\ForecastResponse;

class GetForecastAction
{
    use AsAction;

    public function handle(ForecastRequest $request, bool $hourly = false): ForecastResponse
    {
        $endpoint = $hourly ? 'forecast/hourly' : 'forecast';
        $cacheKey = "nws.forecast.{$request->office}.{$request->gridX}.{$request->gridY}." . ($hourly ? 'hourly' : 'daily');
        
        if (config('nws.cache.enabled')) {
            $cached = Cache::store(config('nws.cache.store'))
                ->get($cacheKey);
                
            if ($cached) {
                // Cache stores RAW API JSON for stability across versions
                return ForecastResponse::fromApiResponse($cached);
            }
        }

        $response = $this->makeApiRequest($request, $endpoint);
        
        if (!$response->successful()) {
            throw new \Exception("NWS API request failed: {$response->status()} - {$response->body()}");
        }

        $raw = $response->json();
        $forecastResponse = ForecastResponse::fromApiResponse($raw);

        if (config('nws.cache.enabled')) {
            Cache::store(config('nws.cache.store'))
                ->put($cacheKey, $raw, config('nws.cache.ttl.forecast'));
        }

        return $forecastResponse;
    }

    private function makeApiRequest(ForecastRequest $request, string $endpoint)
    {
        $url = config('nws.api.base_url') . "/{$request->toUrlPath()}/{$endpoint}";
        
        $httpRequest = Http::withHeaders(array_merge([
                'User-Agent' => config('nws.api.user_agent'),
                'Accept' => 'application/geo+json',
            ], $request->toHeaders()))
            ->timeout(config('nws.api.timeout'))
            ->retry(
                config('nws.api.retry.times'),
                config('nws.api.retry.sleep'),
                function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException;
                }
            );

        $queryParams = $request->toQueryParams();
        
        if (!empty($queryParams)) {
            return $httpRequest->get($url, $queryParams);
        }

        return $httpRequest->get($url);
    }
}

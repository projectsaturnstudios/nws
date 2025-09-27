<?php

namespace ProjectSaturnStudios\NWS\Actions\API;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;
use ProjectSaturnStudios\NWS\DTO\Requests\LocationRequest;
use ProjectSaturnStudios\NWS\DTO\Responses\PointResponse;

class GetPointAction
{
    use AsAction;

    public function handle(LocationRequest $request): PointResponse
    {
        $request->validateCoordinates();
        
        $cacheKey = "nws.point.{$request->latitude}.{$request->longitude}";
        
        // Temporarily disable cache to debug
        // if (config('nws.cache.enabled')) {
        //     $cached = Cache::store(config('nws.cache.store'))
        //         ->get($cacheKey);
        //         
        //     if ($cached) {
        //         return PointResponse::from($cached);
        //     }
        // }

        $response = $this->makeApiRequest($request);
        
        if (!$response->successful()) {
            throw new \Exception("NWS API request failed: {$response->status()} - {$response->body()}");
        }

        $responseData = $response->json();
        
        // Debug: Log what we actually got
        \Log::info('NWS API Response', [
            'status' => $response->status(),
            'has_data' => !empty($responseData),
            'keys' => $responseData ? array_keys($responseData) : [],
            'has_properties' => isset($responseData['properties']),
            'url' => $response->effectiveUri(),
        ]);
        
        if (!$responseData) {
            throw new \Exception("NWS API returned empty response");
        }
        
        if (!isset($responseData['properties'])) {
            throw new \Exception("NWS API response missing 'properties' key. Response: " . json_encode($responseData));
        }

        $pointResponse = PointResponse::fromApiResponse($responseData);

        if (config('nws.cache.enabled')) {
            Cache::store(config('nws.cache.store'))
                ->put($cacheKey, $pointResponse->toArray(), config('nws.cache.ttl.points'));
        }

        return $pointResponse;
    }

    private function makeApiRequest(LocationRequest $request)
    {
        return Http::withHeaders([
                'User-Agent' => config('nws.api.user_agent'),
                'Accept' => 'application/geo+json',
            ])
            ->timeout(config('nws.api.timeout'))
            ->retry(
                config('nws.api.retry.times'),
                config('nws.api.retry.sleep'),
                function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException;
                }
            )
            ->get(config('nws.api.base_url') . "/points/{$request->toUrlPath()}");
    }
}

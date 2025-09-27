<?php

namespace ProjectSaturnStudios\NWS\Actions\API;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;
use ProjectSaturnStudios\NWS\DTO\Requests\ForecastRequest;
use ProjectSaturnStudios\NWS\DTO\Responses\StationCollectionResponse;

class GetStationsAction
{
    use AsAction;

    public function handle(ForecastRequest $request): StationCollectionResponse
    {
        $cacheKey = "nws.stations.{$request->office}.{$request->gridX}.{$request->gridY}";
        
        if (config('nws.cache.enabled')) {
            $cached = Cache::store(config('nws.cache.store'))
                ->get($cacheKey);
                
            if ($cached) {
                return StationCollectionResponse::from($cached);
            }
        }

        $response = $this->makeApiRequest($request);
        
        if (!$response->successful()) {
            throw new \Exception("NWS API request failed: {$response->status()} - {$response->body()}");
        }

        $stationResponse = StationCollectionResponse::fromApiResponse($response->json());

        if (config('nws.cache.enabled')) {
            Cache::store(config('nws.cache.store'))
                ->put($cacheKey, $stationResponse->toArray(), config('nws.cache.ttl.stations'));
        }

        return $stationResponse;
    }

    private function makeApiRequest(ForecastRequest $request)
    {
        $url = config('nws.base_url') . "/{$request->toUrlPath()}/stations";
        
        $httpRequest = Http::withHeaders([
                'User-Agent' => config('nws.user_agent'),
                'Accept' => 'application/geo+json',
            ])
            ->timeout(config('nws.timeout'))
            ->retry(
                config('nws.retry.times'),
                config('nws.retry.sleep'),
                function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException &&
                           in_array($exception->response->status(), config('nws.retry.when', []));
                }
            );

        return $httpRequest->get($url);
    }
}







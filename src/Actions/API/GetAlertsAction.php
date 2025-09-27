<?php

namespace ProjectSaturnStudios\NWS\Actions\API;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;
use ProjectSaturnStudios\NWS\DTO\Requests\AlertsRequest;
use ProjectSaturnStudios\NWS\DTO\Responses\AlertCollectionResponse;

class GetAlertsAction
{
    use AsAction;

    public function handle(AlertsRequest $request): AlertCollectionResponse
    {
        $cacheKey = 'nws.alerts.' . md5(serialize($request->toQueryParams()));
        
        if (config('nws.cache.enabled')) {
            $cached = Cache::store(config('nws.cache.store'))
                ->get($cacheKey);
                
            if ($cached) {
                return AlertCollectionResponse::from($cached);
            }
        }

        $response = $this->makeApiRequest($request);
        
        if (!$response->successful()) {
            throw new \Exception("NWS API request failed: {$response->status()} - {$response->body()}");
        }

        $alertResponse = AlertCollectionResponse::fromApiResponse($response->json());

        if (config('nws.cache.enabled')) {
            Cache::store(config('nws.cache.store'))
                ->put($cacheKey, $alertResponse->toArray(), config('nws.cache.ttl.alerts'));
        }

        return $alertResponse;
    }

    private function makeApiRequest(AlertsRequest $request)
    {
        $url = config('nws.api.base_url') . '/alerts/active';
        
        return Http::withHeaders([
                'User-Agent' => config('nws.api.user_agent'),
                'Accept' => 'application/geo+json',
            ])
            ->timeout(config('nws.api.timeout'))
            ->retry(
                config('nws.api.retry.times'),
                config('nws.api.retry.sleep'),
                function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException &&
                           in_array($exception->response->status(), config('nws.api.retry.when', []));
                }
            )
            ->get($url, $request->toQueryParams());
    }
}

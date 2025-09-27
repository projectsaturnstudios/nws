<?php

namespace ProjectSaturnStudios\NWS\Support\Facades;

use Illuminate\Support\Facades\Facade;
use ProjectSaturnStudios\NWS\NationalWeatherService;

class NWS extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NationalWeatherService::class;
    }
}

<?php

namespace ProjectSaturnStudios\NWS\Providers;

use ProjectSaturnStudios\LaravelDesignPatterns\Providers\BaseServiceProvider;

class NWSServiceProvider extends BaseServiceProvider
{
    protected array $config = [
        'nws' => __DIR__ . '/../../config/nws.php',
    ];

    protected array $publishable_config = [
        ['key' => 'nws', 'file_path' => __DIR__ . '/../../config/nws.php', 'groups' => ['nws']],
    ];

    protected array $routes = [];
    protected array $commands = [];
    protected array $bootables = [
    ];
}

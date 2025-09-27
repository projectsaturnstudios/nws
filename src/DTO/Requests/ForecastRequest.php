<?php

namespace ProjectSaturnStudios\NWS\DTO\Requests;

use Spatie\LaravelData\Data;

class ForecastRequest extends Data
{
    public function __construct(
        public string $office,
        public int $gridX,
        public int $gridY,
        public ?string $units = null,
        public array $featureFlags = [],
    ) {}

    public static function fromGridpoint(string $office, int $gridX, int $gridY): self
    {
        return new self($office, $gridX, $gridY);
    }

    public function withUnits(string $units): self
    {
        return new self(
            $this->office,
            $this->gridX,
            $this->gridY,
            $units,
            $this->featureFlags
        );
    }

    public function withFeatureFlags(array $flags): self
    {
        return new self(
            $this->office,
            $this->gridX,
            $this->gridY,
            $this->units,
            $flags
        );
    }

    public function toUrlPath(): string
    {
        return "gridpoints/{$this->office}/{$this->gridX},{$this->gridY}";
    }

    public function toQueryParams(): array
    {
        $params = [];

        if ($this->units) {
            $params['units'] = $this->units;
        }

        return $params;
    }

    public function toHeaders(): array
    {
        $headers = [];

        if (!empty($this->featureFlags)) {
            $headers['Feature-Flags'] = implode(',', $this->featureFlags);
        }

        return $headers;
    }
}


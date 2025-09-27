<?php

namespace ProjectSaturnStudios\NWS\DTO\Responses;

use Spatie\LaravelData\Data;

class QuantitativeValueData extends Data
{
    public function __construct(
        public ?float $value,
        public ?string $unitCode,
        public ?string $qualityControl = null,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            value: $data['value'] ?? null,
            unitCode: $data['unitCode'] ?? null,
            qualityControl: $data['qualityControl'] ?? null,
        );
    }

    public function getValueInUnit(?string $targetUnit = null): ?float
    {
        if ($this->value === null) {
            return null;
        }

        // If no target unit specified, return raw value
        if (!$targetUnit) {
            return $this->value;
        }

        // Basic unit conversions for common weather units
        return match ([$this->unitCode, $targetUnit]) {
            // Temperature conversions
            ['wmoUnit:degC', 'fahrenheit'] => ($this->value * 9/5) + 32,
            ['wmoUnit:degF', 'celsius'] => ($this->value - 32) * 5/9,
            ['wmoUnit:K', 'celsius'] => $this->value - 273.15,
            ['wmoUnit:K', 'fahrenheit'] => (($this->value - 273.15) * 9/5) + 32,
            
            // Speed conversions
            ['wmoUnit:m_s-1', 'mph'] => $this->value * 2.237,
            ['wmoUnit:km_h-1', 'mph'] => $this->value * 0.621371,
            ['wmoUnit:m_s-1', 'kmh'] => $this->value * 3.6,
            
            // Pressure conversions
            ['wmoUnit:Pa', 'inHg'] => $this->value * 0.0002953,
            ['wmoUnit:Pa', 'mb'] => $this->value / 100,
            
            // Distance conversions
            ['wmoUnit:m', 'ft'] => $this->value * 3.28084,
            ['wmoUnit:m', 'mi'] => $this->value * 0.000621371,
            ['wmoUnit:km', 'mi'] => $this->value * 0.621371,
            
            default => $this->value, // Return original if no conversion available
        };
    }

    public function getFormattedValue(?string $targetUnit = null, int $decimals = 1): string
    {
        $value = $this->getValueInUnit($targetUnit);
        
        if ($value === null) {
            return 'N/A';
        }

        $unit = $targetUnit ?? $this->getDisplayUnit();
        
        return number_format($value, $decimals) . ($unit ? " {$unit}" : '');
    }

    private function getDisplayUnit(): ?string
    {
        return match ($this->unitCode) {
            'wmoUnit:degC' => '°C',
            'wmoUnit:degF' => '°F',
            'wmoUnit:K' => 'K',
            'wmoUnit:m_s-1' => 'm/s',
            'wmoUnit:km_h-1' => 'km/h',
            'wmoUnit:Pa' => 'Pa',
            'wmoUnit:m' => 'm',
            'wmoUnit:km' => 'km',
            'wmoUnit:percent' => '%',
            default => $this->unitCode,
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get;

final class ByMetricPeriodsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'period',
        'value',
    ];

    protected const array VALIDATION = [
        'value' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get\PeriodsItem\PeriodsItemPeriodResponse $period;
    public int $value {
        set {
            $this->assigning('value', $value);
            $this->value = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => is_int($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

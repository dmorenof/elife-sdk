<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Metrics\ByType\ById\ByMetric;

/**
 * Metric over time period list
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'periods',
        'totalPeriods',
        'totalValue',
    ];

    protected const array VALIDATION = [
        'periods' => [
            'uniqueItems' => true,
        ],
        'totalPeriods' => [
            'minimum' => 0,
        ],
        'totalValue' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\Metrics\ByType\ById\ByMetric\Get\ByMetricPeriodsCollection $periods {
        set {
            $this->assigning('periods', $value);
            $this->periods = $value;
        }
    }
    public int $totalPeriods {
        set {
            $this->assigning('totalPeriods', $value);
            $this->totalPeriods = $value;
        }
    }
    public int $totalValue {
        set {
            $this->assigning('totalValue', $value);
            $this->totalValue = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'totalPeriods' => is_int($value) ? $this->totalPeriods = $value : parent::assignMember($name, $value),
            'totalValue' => is_int($value) ? $this->totalValue = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

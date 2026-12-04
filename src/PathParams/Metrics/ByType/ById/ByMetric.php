<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById;

final class ByMetric extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'metric',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'metric' => 'metric',
            'type' => 'type',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $id;
    public \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Path\PathMetricEnum $metric;
    public \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Path\PathTypeEnum $type;
}

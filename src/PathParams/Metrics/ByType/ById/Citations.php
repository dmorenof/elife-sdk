<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById;

final class Citations extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'type' => 'type',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $id;
    public \ElifeSDK\Enums\Metrics\ByType\ById\Citations\Get\Path\PathTypeEnum $type;
}

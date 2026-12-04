<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Recommendations\ByType;

final class ById extends \SDKGenerator\Runtime\DTO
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
    public \ElifeSDK\Enums\Recommendations\ByType\ById\Get\Path\PathTypeEnum $type;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById\Citations\Version;

final class ByVersion extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'type',
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'type' => 'type',
            'version' => 'version',
        ],
        'query' => [],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'version' => [
            'minimum' => 1,
        ],
    ];

    public string $id;
    public \ElifeSDK\Enums\Metrics\ByType\ById\Citations\Version\ByVersion\Get\Path\PathTypeEnum $type;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }
}

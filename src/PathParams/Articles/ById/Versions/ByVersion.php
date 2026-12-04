<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Articles\ById\Versions;

final class ByVersion extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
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

    public int $id;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }
}

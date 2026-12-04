<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams\Recommendations\ByType;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 1,
        ],
        'perPage' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
    ];

    public ?\ElifeSDK\Enums\Recommendations\ByType\ById\Get\Query\QueryOrderEnum $order;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }
}

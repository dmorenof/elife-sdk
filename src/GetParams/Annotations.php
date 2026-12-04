<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class Annotations extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'access',
        'by',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'access' => 'access',
            'by' => 'by',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'use-date' => 'useDate',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
        'useDate' => 'use-date',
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

    public \ElifeSDK\Enums\Annotations\Get\Query\QueryAccessEnum $access;
    public string $by;
    public ?\ElifeSDK\Enums\Annotations\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\Annotations\Get\Query\UseDateEnum $useDate;
}

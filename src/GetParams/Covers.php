<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class Covers extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'end-date' => 'endDate',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'sort' => 'sort',
            'start-date' => 'startDate',
            'use-date' => 'useDate',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'end-date' => 'endDate',
        'per-page' => 'perPage',
        'start-date' => 'startDate',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'endDate' => 'end-date',
        'perPage' => 'per-page',
        'startDate' => 'start-date',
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

    public ?string $endDate;
    public ?\ElifeSDK\Enums\Covers\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\Covers\Get\Query\QuerySortEnum $sort;
    public ?string $startDate;
    public ?\ElifeSDK\Enums\Covers\Get\Query\UseDateEnum $useDate;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class PromotionalCollections extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'containing[]' => 'containing',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'subject[]' => 'subject',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'containing[]' => 'containing',
        'per-page' => 'perPage',
        'subject[]' => 'subject',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'containing' => 'containing[]',
        'perPage' => 'per-page',
        'subject' => 'subject[]',
    ];

    protected const array VALIDATION = [
        'containing' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'page' => [
            'minimum' => 1,
        ],
        'perPage' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
        'subject' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $containing;
    public ?\ElifeSDK\Enums\PromotionalCollections\Get\Query\QueryOrderEnum $order;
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
    /** @var list<string>|null */
    public ?array $subject;
}

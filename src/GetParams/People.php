<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class People extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'subject[]' => 'subject',
            'type[]' => 'type',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
        'subject[]' => 'subject',
        'type[]' => 'type',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
        'subject' => 'subject[]',
        'type' => 'type[]',
    ];

    protected const array VALIDATION = [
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
        'type' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?\ElifeSDK\Enums\People\Get\Query\QueryOrderEnum $order;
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
    /** @var list<string>|null */
    public ?array $type;
}

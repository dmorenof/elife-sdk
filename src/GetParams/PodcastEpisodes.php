<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class PodcastEpisodes extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'containing[]' => 'containing',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'containing[]' => 'containing',
        'per-page' => 'perPage',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'containing' => 'containing[]',
        'perPage' => 'per-page',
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
    ];

    /** @var list<string>|null */
    public ?array $containing;
    public ?\ElifeSDK\Enums\PodcastEpisodes\Get\Query\QueryOrderEnum $order;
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

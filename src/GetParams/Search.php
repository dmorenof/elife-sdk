<?php

declare(strict_types=1);

namespace ElifeSDK\GetParams;

final class Search extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'for_',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'elifeAssessmentSignificance[]' => 'elifeAssessmentSignificance',
            'elifeAssessmentStrength[]' => 'elifeAssessmentStrength',
            'end-date' => 'endDate',
            'for' => 'for_',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'sort' => 'sort',
            'start-date' => 'startDate',
            'subject[]' => 'subject',
            'type[]' => 'type',
            'use-date' => 'useDate',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'elifeAssessmentSignificance[]' => 'elifeAssessmentSignificance',
        'elifeAssessmentStrength[]' => 'elifeAssessmentStrength',
        'end-date' => 'endDate',
        'for' => 'for_',
        'per-page' => 'perPage',
        'start-date' => 'startDate',
        'subject[]' => 'subject',
        'type[]' => 'type',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'elifeAssessmentSignificance' => 'elifeAssessmentSignificance[]',
        'elifeAssessmentStrength' => 'elifeAssessmentStrength[]',
        'endDate' => 'end-date',
        'for_' => 'for',
        'perPage' => 'per-page',
        'startDate' => 'start-date',
        'subject' => 'subject[]',
        'type' => 'type[]',
        'useDate' => 'use-date',
    ];

    protected const array VALIDATION = [
        'elifeAssessmentSignificance' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'fundamental',
                        'important',
                        'landmark',
                        'not-applicable',
                        'not-assigned',
                        'useful',
                        'valuable',
                    ],
                ],
            ],
        ],
        'elifeAssessmentStrength' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'compelling',
                        'convincing',
                        'exceptional',
                        'inadequate',
                        'incomplete',
                        'not-applicable',
                        'not-assigned',
                        'solid',
                    ],
                ],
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
        'type' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'blog-article',
                        'collection',
                        'correction',
                        'editorial',
                        'expression-concern',
                        'feature',
                        'insight',
                        'interview',
                        'labs-post',
                        'podcast-episode',
                        'registered-report',
                        'replication-study',
                        'research-advance',
                        'research-article',
                        'research-communication',
                        'retraction',
                        'review-article',
                        'reviewed-preprint',
                        'scientific-correspondence',
                        'short-report',
                        'tools-resources',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $elifeAssessmentSignificance;
    /** @var list<string>|null */
    public ?array $elifeAssessmentStrength;
    public ?string $endDate;
    public string $for_;
    public ?\ElifeSDK\Enums\Search\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\Search\Get\Query\QuerySortEnum $sort;
    public ?string $startDate;
    /** @var list<string>|null */
    public ?array $subject;
    /** @var list<string>|null */
    public ?array $type;
    public ?\ElifeSDK\Enums\Search\Get\Query\UseDateEnum $useDate;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding2\AwardsItem;

final class RecipientsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AllOfRecipientsDTO2Variant1\DTO2Variant1DTO::class, \ElifeSDK\DTOs\RecipientsDTO2Variant2\DTO2Variant2DTO::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'person',
                            ],
                        ],
                    ],
                    'required' => [
                        'type',
                    ],
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Person',
                ],
            ],
        ],
        [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'group',
                    ],
                ],
            ],
            'required' => [
                'name',
                'type',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Name' => [
            'kind' => 'object',
            'properties' => [
                'index' => [
                    'kind' => 'mixed',
                ],
                'preferred' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
            ],
            'required' => [
                'index',
                'preferred',
            ],
        ],
        'Person' => [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'Name',
                ],
                'orcid' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
                    ],
                ],
            ],
            'required' => [
                'name',
            ],
        ],
    ];
}

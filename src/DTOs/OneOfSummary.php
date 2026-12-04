<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfSummary extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\List35::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'Paragraph',
        ],
        [
            'kind' => 'reference',
            'ref' => 'List35',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'List35' => [
            'kind' => 'object',
            'properties' => [
                'items' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'oneOf',
                        'branches' => [
                            [
                                'kind' => 'string',
                            ],
                            [
                                'kind' => 'array',
                                'rules' => [
                                    'schema' => [
                                        'type' => 'array',
                                        'items' => true,
                                    ],
                                ],
                                'items' => [
                                    'kind' => 'mixed',
                                    'rules' => [
                                        'schema' => true,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'prefix' => [
                    'kind' => 'string',
                    'enum' => [
                        'alpha-lower',
                        'alpha-upper',
                        'bullet',
                        'none',
                        'number',
                        'roman-lower',
                        'roman-upper',
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'list',
                    ],
                ],
            ],
            'required' => [
                'items',
                'prefix',
                'type',
            ],
        ],
        'Paragraph' => [
            'kind' => 'object',
            'properties' => [
                'text' => [
                    'kind' => 'string',
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'paragraph',
                    ],
                ],
            ],
            'required' => [
                'text',
                'type',
            ],
        ],
    ];
}

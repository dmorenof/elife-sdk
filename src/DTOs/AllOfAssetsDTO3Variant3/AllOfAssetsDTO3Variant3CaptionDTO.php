<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO3Variant3;

final class AllOfAssetsDTO3Variant3CaptionDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\OneOfSummary::class, \ElifeSDK\DTOs\AllOfAssetsDTO3Variant3CaptionDTOVariant3\CaptionDTOVariant3DTO::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'MathML',
        ],
        [
            'kind' => 'reference',
            'ref' => 'Summary',
        ],
        [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'HTMLID',
                ],
                'tables' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'pattern' => '^<table>[\\s\\S]+</table>$',
                        ],
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'table',
                    ],
                ],
            ],
            'additional' => false,
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'HTMLID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[^\\s]+$',
            ],
        ],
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
        'MathML' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'HTMLID',
                ],
                'label' => [
                    'kind' => 'string',
                ],
                'mathml' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^<math>[\\s\\S]+</math>$',
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'mathml',
                    ],
                ],
            ],
            'required' => [
                'mathml',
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
        'Summary' => [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Paragraph',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'List35',
                ],
            ],
        ],
    ];
}

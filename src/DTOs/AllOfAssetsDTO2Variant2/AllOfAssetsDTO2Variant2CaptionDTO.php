<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO2Variant2;

final class AllOfAssetsDTO2Variant2CaptionDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\AllOfAssetsDTO2Variant2CaptionDTOVariant3\CaptionDTOVariant3DTO::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'MathML',
        ],
        [
            'kind' => 'reference',
            'ref' => 'Paragraph',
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
    ];
}

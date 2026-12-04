<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Footnote;

final class TextDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\MathML::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'Paragraph',
        ],
        [
            'kind' => 'reference',
            'ref' => 'MathML',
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

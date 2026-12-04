<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AbstractDTO;

final class ContentDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\ContentDTOVariant1DTO::class, \ElifeSDK\DTOs\Paragraph::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'object',
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Paragraph',
                    ],
                ],
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'HTMLID',
                ],
                'title' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'section',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'reference',
            'ref' => 'Paragraph',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'HTMLID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[^\\s]+$',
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

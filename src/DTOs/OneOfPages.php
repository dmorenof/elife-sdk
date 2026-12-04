<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfPages extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\PagesVariant1DTO::class, 'string'];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'object',
            'properties' => [
                'first' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[A-Za-z0-9\\.]+$',
                    ],
                ],
                'last' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[A-Za-z0-9\\.]+$',
                    ],
                ],
                'range' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?)(, ([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?))*$',
                    ],
                ],
            ],
            'required' => [
                'first',
                'last',
                'range',
            ],
        ],
        [
            'kind' => 'string',
            'rules' => [
                'minLength' => 1,
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [];
}

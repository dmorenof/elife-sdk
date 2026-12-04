<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\List35;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', 'array'];
    protected const array BRANCH_SCHEMAS = [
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
    ];
    protected const array SCHEMA_DEFINITIONS = [];
}

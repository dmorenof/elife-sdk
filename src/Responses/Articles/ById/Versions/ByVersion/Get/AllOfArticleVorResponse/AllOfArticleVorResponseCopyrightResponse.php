<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseCopyrightResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfAllOfArticleVorResponseCopyrightResponse2Variant1\Response2Variant1Response::class, \ElifeSDK\Responses\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\Response2Variant2Response::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'license' => [
                            'kind' => 'string',
                            'enum' => [
                                'CC0-1.0',
                            ],
                        ],
                    ],
                    'required' => [
                        'license',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'statement' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'statement',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'holder' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'license' => [
                            'kind' => 'string',
                            'enum' => [
                                'CC-BY-1.0',
                                'CC-BY-2.0',
                                'CC-BY-2.5',
                                'CC-BY-3.0',
                                'CC-BY-4.0',
                            ],
                        ],
                    ],
                    'required' => [
                        'holder',
                        'license',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'statement' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'statement',
                    ],
                ],
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [];
}

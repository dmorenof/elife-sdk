<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ContentVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1\Variant3Variant1Response::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'allOf',
                    'branches' => [
                        [
                            'kind' => 'object',
                            'properties' => [
                                'type' => [
                                    'kind' => 'string',
                                    'enum' => [
                                        'collection',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'CollectionSnippet2',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                ],
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'CollectionSnippet2' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'image' => [
                    'kind' => 'object',
                    'properties' => [
                        'thumbnail' => [
                            'kind' => 'reference',
                            'ref' => 'IIIFImage',
                        ],
                    ],
                    'required' => [
                        'thumbnail',
                    ],
                ],
                'impactStatement' => [
                    'kind' => 'string',
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'selectedCurator' => [
                    'kind' => 'allOf',
                    'branches' => [
                        [
                            'kind' => 'reference',
                            'ref' => 'PersonSnippet2',
                        ],
                        [
                            'kind' => 'object',
                            'properties' => [
                                'etAl' => [
                                    'kind' => 'boolean',
                                ],
                            ],
                        ],
                    ],
                ],
                'subjects' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'SubjectSnippet',
                    ],
                ],
                'title' => [
                    'kind' => 'string',
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
            ],
            'required' => [
                'id',
                'image',
                'published',
                'selectedCurator',
                'title',
            ],
        ],
        'ELifeID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[a-z0-9-]+$',
            ],
        ],
        'File' => [
            'kind' => 'object',
            'properties' => [
                'filename' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[A-Za-z0-9_. ()-]+\\.[a-z0-9]+$',
                    ],
                ],
                'mediaType' => [
                    'kind' => 'reference',
                    'ref' => 'MediaType',
                ],
                'uri' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'filename',
                'mediaType',
                'uri',
            ],
        ],
        'FocalPoint' => [
            'kind' => 'object',
            'properties' => [
                'x' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 0,
                        'maximum' => 100,
                    ],
                ],
                'y' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 0,
                        'maximum' => 100,
                    ],
                ],
            ],
            'required' => [
                'x',
                'y',
            ],
        ],
        'HasAttribution' => [
            'kind' => 'object',
            'properties' => [
                'attribution' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                    ],
                ],
            ],
        ],
        'IIIFImage' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasAttribution',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'alt' => [
                            'kind' => 'string',
                        ],
                        'focalPoint' => [
                            'kind' => 'reference',
                            'ref' => 'FocalPoint',
                        ],
                        'size' => [
                            'kind' => 'object',
                            'properties' => [
                                'height' => [
                                    'kind' => 'integer',
                                    'rules' => [
                                        'minimum' => 1,
                                    ],
                                ],
                                'width' => [
                                    'kind' => 'integer',
                                    'rules' => [
                                        'minimum' => 1,
                                    ],
                                ],
                            ],
                            'required' => [
                                'height',
                                'width',
                            ],
                        ],
                        'source' => [
                            'kind' => 'reference',
                            'ref' => 'File',
                        ],
                        'uri' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$',
                            ],
                        ],
                    ],
                    'required' => [
                        'alt',
                        'size',
                        'source',
                        'uri',
                    ],
                ],
            ],
        ],
        'MediaType' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$',
            ],
        ],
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
        'PersonSnippet2' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Person',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'ELifeID',
                        ],
                        'image' => [
                            'kind' => 'reference',
                            'ref' => 'IIIFImage',
                        ],
                        'type' => [
                            'kind' => 'reference',
                            'ref' => 'Type',
                        ],
                    ],
                    'required' => [
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        'PublicationDateUTC' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^....-..-..T..:..:..Z$',
            ],
        ],
        'SubjectSnippet' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'name' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
            ],
            'required' => [
                'id',
                'name',
            ],
        ],
        'Type' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'string',
                    'enum' => [
                        'director',
                        'early-career',
                        'ethics-committee',
                        'executive',
                        'leadership',
                        'reviewing-editor',
                        'senior-editor',
                    ],
                ],
                'label' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
            ],
            'required' => [
                'id',
                'label',
            ],
        ],
    ];
}

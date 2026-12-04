<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class Content61Variant3DTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AllOfContent61Variant3DTOVariant1\Variant3DTOVariant1DTO::class, \ElifeSDK\DTOs\AllOfContent61Variant3DTOVariant2\Variant3DTOVariant2DTO::class, \ElifeSDK\DTOs\AllOfContent61Variant3DTOVariant3\Variant3DTOVariant3DTO::class, \ElifeSDK\DTOs\AllOfContent61Variant3DTOVariant4\Variant3DTOVariant4DTO::class];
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
                                        'blog-article',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'BlogArticleSnippet',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                ],
            ],
        ],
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
                                        'digest',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'DigestSnippet',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                ],
            ],
        ],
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
                                        'event',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'EventSnippet',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                ],
            ],
        ],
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
                                        'interview',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'InterviewSnippet',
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
        'BlogArticleSnippet' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'impactStatement' => [
                    'kind' => 'string',
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'subjects' => [
                    'kind' => 'array',
                    'rules' => [
                        'uniqueItems' => true,
                    ],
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
                'published',
                'title',
            ],
        ],
        'DigestSnippet' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'image' => [
                    'kind' => 'object',
                    'properties' => [
                        'social' => [
                            'kind' => 'reference',
                            'ref' => 'IIIFImage',
                        ],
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
                'stage' => [
                    'kind' => 'string',
                    'enum' => [
                        'preview',
                        'published',
                    ],
                ],
                'subjects' => [
                    'kind' => 'array',
                    'rules' => [
                        'uniqueItems' => true,
                    ],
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
                'stage',
                'title',
            ],
        ],
        'ELifeID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[a-z0-9-]+$',
            ],
        ],
        'EventSnippet' => [
            'kind' => 'object',
            'properties' => [
                'ends' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'impactStatement' => [
                    'kind' => 'string',
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'starts' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'timezone' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[A-Za-z]+(/[A-Za-z_-]+)+$',
                    ],
                ],
                'title' => [
                    'kind' => 'string',
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'uri' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'ends',
                'id',
                'published',
                'starts',
                'title',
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
        'InterviewSnippet' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'InterviewSnippetCommonProperties',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'image' => [
                            'kind' => 'mixed',
                        ],
                    ],
                ],
            ],
        ],
        'InterviewSnippetCommonProperties' => [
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
                ],
                'impactStatement' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'interviewee' => [
                    'kind' => 'reference',
                    'ref' => 'Person',
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'title' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
            ],
            'required' => [
                'id',
                'interviewee',
                'published',
                'title',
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
    ];
}

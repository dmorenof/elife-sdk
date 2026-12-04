<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfCurrentItemsItemResponse2Variant3;

final class Response2Variant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant1\Variant3Variant1Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2\Variant3Variant2Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant3\Variant3Variant3Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant4\Variant3Variant4Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant5\Variant3Variant5Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant6\Variant3Variant6Response::class, \ElifeSDK\Responses\Variant3Variant7Response::class, \ElifeSDK\Responses\Variant3Variant8Response::class, \ElifeSDK\Responses\Variant3Variant9Response::class];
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
                            'ref' => 'BlogArticleSnippet6',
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
                                        'collection',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'CollectionSnippet4',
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
                            'ref' => 'DigestSnippet6',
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
                            'ref' => 'EventSnippet3',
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
                            'ref' => 'InterviewSnippet3',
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
                                        'labs-post',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'LabsPostSnippet',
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
                                        'podcast-episode',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'PodcastEpisodeSnippet3',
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
                    'kind' => 'reference',
                    'ref' => 'PodcastEpisodeChapter',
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
                                        'press-package',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'PressPackageSnippet',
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
        'BlogArticleSnippet6' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
            ],
            'required' => [
                'id',
                'published',
                'title',
            ],
        ],
        'CollectionSnippet4' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'DateTimeISO8601WithNumericUTCTimezone2' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^....-..-..T..:..:..Z$',
            ],
        ],
        'DigestSnippet6' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'EventSnippet3' => [
            'kind' => 'object',
            'properties' => [
                'ends' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
                'starts' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'InterviewSnippet3' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'InterviewSnippetCommonProperties3',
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
        'InterviewSnippetCommonProperties3' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
                'title' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
            ],
            'required' => [
                'id',
                'interviewee',
                'published',
                'title',
            ],
        ],
        'LabsPostSnippet' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
                'title' => [
                    'kind' => 'string',
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
            ],
            'required' => [
                'id',
                'image',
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
        'PodcastEpisodeChapter' => [
            'kind' => 'object',
            'properties' => [
                'chapter' => [
                    'kind' => 'reference',
                    'ref' => 'PodcastEpisodeChapter2',
                ],
                'episode' => [
                    'kind' => 'reference',
                    'ref' => 'PodcastEpisodeSnippet3',
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'podcast-episode-chapter',
                    ],
                ],
            ],
            'required' => [
                'chapter',
                'episode',
                'type',
            ],
        ],
        'PodcastEpisodeChapter2' => [
            'kind' => 'object',
            'properties' => [
                'impactStatement' => [
                    'kind' => 'string',
                ],
                'longTitle' => [
                    'kind' => 'string',
                ],
                'number' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 1,
                    ],
                ],
                'time' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 0,
                    ],
                ],
                'title' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'number',
                'time',
                'title',
            ],
        ],
        'PodcastEpisodeSnippet3' => [
            'kind' => 'object',
            'properties' => [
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
                'number' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 1,
                    ],
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
                'sources' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'object',
                        'properties' => [
                            'mediaType' => [
                                'kind' => 'mixed',
                                'rules' => [
                                    'schema' => true,
                                    'jsonSchema' => '{"allOf":[{"type":"string","pattern":"^([a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+\\/[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+=(([a-zA-Z0-9\\\\.\\\\-]+)|(\\".+\\")))*$"},{"pattern":"^audio\\/"}]}',
                                ],
                            ],
                            'uri' => [
                                'kind' => 'string',
                                'rules' => [
                                    'pattern' => '^https://',
                                ],
                            ],
                        ],
                        'required' => [
                            'mediaType',
                            'uri',
                        ],
                    ],
                ],
                'title' => [
                    'kind' => 'string',
                ],
                'updated' => [
                    'kind' => 'reference',
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
            ],
            'required' => [
                'image',
                'number',
                'published',
                'sources',
                'title',
            ],
        ],
        'PressPackageSnippet' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                ],
            ],
            'required' => [
                'id',
                'published',
                'title',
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

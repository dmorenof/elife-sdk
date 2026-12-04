<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent64 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PoASnippet10::class, \ElifeSDK\DTOs\Article\VoRSnippet23::class, \ElifeSDK\DTOs\Content64Variant3DTO::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'ArticlePoASnippet10',
        ],
        [
            'kind' => 'reference',
            'ref' => 'ArticleVoRSnippet23',
        ],
        [
            'kind' => 'oneOf',
            'branches' => [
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
                                                'reviewed-preprint',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'kind' => 'reference',
                                    'ref' => 'ReviewedPreprintSnippet6',
                                ],
                            ],
                        ],
                        [
                            'kind' => 'object',
                        ],
                    ],
                ],
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'ArticlePoASnippet10' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ArticleSnippet14',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'status' => [
                            'kind' => 'string',
                            'enum' => [
                                'poa',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'ArticleSnippet14' => [
            'kind' => 'object',
            'properties' => [
                'authorLine' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'doi' => [
                    'kind' => 'reference',
                    'ref' => 'DOI',
                ],
                'elocationId' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'ELifeID',
                ],
                'image' => [
                    'kind' => 'object',
                    'rules' => [
                        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
                    ],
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
                ],
                'pdf' => [
                    'kind' => 'string',
                ],
                'published' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'researchOrganisms' => [
                    'kind' => 'array',
                    'rules' => [
                        'uniqueItems' => true,
                    ],
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
                'stage' => [
                    'kind' => 'string',
                    'enum' => [
                        'preview',
                        'published',
                    ],
                ],
                'statusDate' => [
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
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'titlePrefix' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'correction',
                        'editorial',
                        'expression-concern',
                        'feature',
                        'insight',
                        'registered-report',
                        'replication-study',
                        'research-advance',
                        'research-article',
                        'research-communication',
                        'retraction',
                        'review-article',
                        'scientific-correspondence',
                        'short-report',
                        'tools-resources',
                    ],
                ],
                'version' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 1,
                    ],
                ],
                'versionDate' => [
                    'kind' => 'reference',
                    'ref' => 'PublicationDateUTC',
                ],
                'volume' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 1,
                    ],
                ],
            ],
            'required' => [
                'doi',
                'elocationId',
                'id',
                'stage',
                'title',
                'type',
                'version',
                'volume',
            ],
        ],
        'ArticleVoRSnippet23' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ArticleSnippet14',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'HasElifeAssessment23',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'curationLabels' => [
                            'kind' => 'array',
                            'rules' => [
                                'uniqueItems' => true,
                            ],
                            'items' => [
                                'kind' => 'string',
                                'rules' => [
                                    'minLength' => 1,
                                ],
                            ],
                        ],
                        'doiVersion' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'figuresPdf' => [
                            'kind' => 'string',
                        ],
                        'impactStatement' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'reviewedDate' => [
                            'kind' => 'reference',
                            'ref' => 'PublicationDateUTC',
                        ],
                        'status' => [
                            'kind' => 'string',
                            'enum' => [
                                'vor',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'AssetFile39' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption37',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'HasAttribution',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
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
                [
                    'kind' => 'reference',
                    'ref' => 'File',
                ],
            ],
        ],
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
        'Box34' => [
            'kind' => 'object',
            'rules' => [
                'jsonSchema' => '{"dependentRequired":{"doi":["id"]}}',
            ],
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Content63',
                    ],
                ],
                'doi' => [
                    'kind' => 'reference',
                    'ref' => 'DOI',
                ],
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'HTMLID',
                ],
                'label' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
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
                        'box',
                    ],
                ],
            ],
            'required' => [
                'content',
                'title',
                'type',
            ],
        ],
        'Button' => [
            'kind' => 'object',
            'properties' => [
                'text' => [
                    'kind' => 'string',
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'button',
                    ],
                ],
                'uri' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'text',
                'type',
                'uri',
            ],
        ],
        'Code' => [
            'kind' => 'object',
            'properties' => [
                'code' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'language' => [
                    'kind' => 'string',
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'code',
                    ],
                ],
            ],
            'required' => [
                'code',
                'type',
            ],
        ],
        'Content62' => [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'oneOf',
                    'branches' => [
                        [
                            'kind' => 'reference',
                            'ref' => 'Content63',
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'Box34',
                        ],
                    ],
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Section34',
                ],
            ],
        ],
        'Content63' => [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Button',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Code',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Excerpt35',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Figshare',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Figure35',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Image33',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'GoogleMap',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'List36',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'MathML',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Summary',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Profile29',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Question33',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Quote33',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Table33',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Tweet',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Video33',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'YouTubeVideo33',
                ],
            ],
        ],
        'DOI' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$',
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
        'Excerpt35' => [
            'kind' => 'object',
            'properties' => [
                'cite' => [
                    'kind' => 'string',
                ],
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'oneOf',
                        'branches' => [
                            [
                                'kind' => 'reference',
                                'ref' => 'Code',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'List36',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'MathML',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'Summary',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'Table33',
                            ],
                        ],
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'excerpt',
                    ],
                ],
            ],
            'required' => [
                'content',
                'type',
            ],
        ],
        'Figshare' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'height' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'id' => [
                            'kind' => 'string',
                        ],
                        'title' => [
                            'kind' => 'string',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'figshare',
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
                        'id',
                        'title',
                        'type',
                        'width',
                    ],
                ],
            ],
        ],
        'Figure35' => [
            'kind' => 'object',
            'properties' => [
                'assets' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'oneOf',
                        'branches' => [
                            [
                                'kind' => 'allOf',
                                'branches' => [
                                    [
                                        'kind' => 'allOf',
                                        'branches' => [
                                            [
                                                'kind' => 'reference',
                                                'ref' => 'Image33',
                                            ],
                                            [
                                                'kind' => 'object',
                                                'properties' => [
                                                    'inline' => [
                                                        'kind' => 'mixed',
                                                        'rules' => [
                                                            'jsonSchema' => '{"enum":[false]}',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'kind' => 'object',
                                        'properties' => [
                                            'doi' => [
                                                'kind' => 'reference',
                                                'ref' => 'DOI',
                                            ],
                                            'label' => [
                                                'kind' => 'string',
                                                'rules' => [
                                                    'minLength' => 1,
                                                ],
                                            ],
                                            'sourceData' => [
                                                'kind' => 'array',
                                                'items' => [
                                                    'kind' => 'reference',
                                                    'ref' => 'AssetFile39',
                                                ],
                                            ],
                                        ],
                                        'required' => [
                                            'label',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'kind' => 'allOf',
                                'branches' => [
                                    [
                                        'kind' => 'reference',
                                        'ref' => 'Table33',
                                    ],
                                    [
                                        'kind' => 'object',
                                        'properties' => [
                                            'doi' => [
                                                'kind' => 'reference',
                                                'ref' => 'DOI',
                                            ],
                                            'label' => [
                                                'kind' => 'string',
                                                'rules' => [
                                                    'minLength' => 1,
                                                ],
                                            ],
                                            'sourceData' => [
                                                'kind' => 'array',
                                                'items' => [
                                                    'kind' => 'reference',
                                                    'ref' => 'AssetFile39',
                                                ],
                                            ],
                                        ],
                                        'required' => [
                                            'label',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'kind' => 'allOf',
                                'branches' => [
                                    [
                                        'kind' => 'reference',
                                        'ref' => 'Video33',
                                    ],
                                    [
                                        'kind' => 'object',
                                        'properties' => [
                                            'doi' => [
                                                'kind' => 'reference',
                                                'ref' => 'DOI',
                                            ],
                                            'label' => [
                                                'kind' => 'string',
                                                'rules' => [
                                                    'minLength' => 1,
                                                ],
                                            ],
                                            'sourceData' => [
                                                'kind' => 'array',
                                                'items' => [
                                                    'kind' => 'reference',
                                                    'ref' => 'AssetFile39',
                                                ],
                                            ],
                                        ],
                                        'required' => [
                                            'label',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'figure',
                    ],
                ],
            ],
            'required' => [
                'assets',
                'type',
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
        'Footnote33' => [
            'kind' => 'object',
            'rules' => [
                'jsonSchema' => '{"dependentRequired":{"id":["label"],"label":["id"]}}',
            ],
            'properties' => [
                'id' => [
                    'kind' => 'reference',
                    'ref' => 'HTMLID',
                ],
                'label' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'text' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'oneOf',
                        'branches' => [
                            [
                                'kind' => 'reference',
                                'ref' => 'Summary',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'MathML',
                            ],
                        ],
                    ],
                ],
            ],
            'required' => [
                'text',
            ],
        ],
        'GoogleMap' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'id' => [
                            'kind' => 'string',
                        ],
                        'title' => [
                            'kind' => 'string',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'google-map',
                            ],
                        ],
                    ],
                    'required' => [
                        'id',
                        'title',
                        'type',
                    ],
                ],
            ],
        ],
        'HTMLID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[^\\s]+$',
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
        'HasCaption37' => [
            'kind' => 'object',
            'properties' => [
                'caption' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'oneOf',
                        'branches' => [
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
                        ],
                    ],
                ],
                'title' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
            ],
        ],
        'HasElifeAssessment23' => [
            'kind' => 'object',
            'properties' => [
                'elifeAssessment' => [
                    'kind' => 'object',
                    'properties' => [
                        'content' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Content62',
                            ],
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'scietyUri' => [
                            'kind' => 'string',
                        ],
                        'significance' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'string',
                                'enum' => [
                                    'fundamental',
                                    'important',
                                    'landmark',
                                    'useful',
                                    'valuable',
                                ],
                            ],
                        ],
                        'strength' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'string',
                                'enum' => [
                                    'compelling',
                                    'convincing',
                                    'exceptional',
                                    'inadequate',
                                    'incomplete',
                                    'solid',
                                ],
                            ],
                        ],
                        'title' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'content',
                        'title',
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
        'Image33' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption37',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'image' => [
                            'kind' => 'reference',
                            'ref' => 'IIIFImage',
                        ],
                        'inline' => [
                            'kind' => 'boolean',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'image',
                            ],
                        ],
                    ],
                    'required' => [
                        'image',
                        'type',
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
        'List36' => [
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
                                    'minItems' => 1,
                                ],
                                'items' => [
                                    'kind' => 'reference',
                                    'ref' => 'Content63',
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
        'Profile29' => [
            'kind' => 'object',
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Summary',
                    ],
                ],
                'image' => [
                    'kind' => 'reference',
                    'ref' => 'IIIFImage',
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'profile',
                    ],
                ],
            ],
            'required' => [
                'content',
                'image',
                'type',
            ],
        ],
        'PublicationDateUTC' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^....-..-..T..:..:..Z$',
            ],
        ],
        'Question33' => [
            'kind' => 'object',
            'properties' => [
                'answer' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Summary',
                    ],
                ],
                'question' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'question',
                    ],
                ],
            ],
            'required' => [
                'answer',
                'question',
                'type',
            ],
        ],
        'Quote33' => [
            'kind' => 'object',
            'properties' => [
                'cite' => [
                    'kind' => 'string',
                ],
                'text' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Summary',
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'quote',
                    ],
                ],
            ],
            'required' => [
                'text',
                'type',
            ],
        ],
        'ReviewedPreprintSnippet6' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasElifeAssessment23',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'authorLine' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'curationLabels' => [
                            'kind' => 'array',
                            'rules' => [
                                'uniqueItems' => true,
                            ],
                            'items' => [
                                'kind' => 'string',
                                'rules' => [
                                    'minLength' => 1,
                                ],
                            ],
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'elocationId' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'ELifeID',
                        ],
                        'image' => [
                            'kind' => 'object',
                            'rules' => [
                                'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
                            ],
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
                        ],
                        'pdf' => [
                            'kind' => 'string',
                        ],
                        'published' => [
                            'kind' => 'reference',
                            'ref' => 'PublicationDateUTC',
                        ],
                        'reviewedDate' => [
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
                        'status' => [
                            'kind' => 'string',
                            'enum' => [
                                'final',
                                'reviewed',
                            ],
                        ],
                        'statusDate' => [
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
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'titlePrefix' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'version' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'versionDate' => [
                            'kind' => 'reference',
                            'ref' => 'PublicationDateUTC',
                        ],
                        'volume' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'Section34' => [
            'kind' => 'object',
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Content62',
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
            'required' => [
                'content',
                'title',
                'type',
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
        'Table33' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption37',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'HasAttribution',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'footnotes' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Footnote33',
                            ],
                        ],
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
                    'required' => [
                        'tables',
                        'type',
                    ],
                ],
            ],
        ],
        'Tweet' => [
            'kind' => 'object',
            'properties' => [
                'accountId' => [
                    'kind' => 'string',
                ],
                'accountLabel' => [
                    'kind' => 'string',
                ],
                'conversation' => [
                    'kind' => 'boolean',
                ],
                'date' => [
                    'kind' => 'string',
                    'rules' => [
                        'pattern' => '^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$',
                    ],
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'mediaCard' => [
                    'kind' => 'boolean',
                ],
                'text' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'tweet',
                    ],
                ],
            ],
            'required' => [
                'accountId',
                'accountLabel',
                'date',
                'id',
                'text',
                'type',
            ],
        ],
        'Video33' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption37',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'HasAttribution',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'autoplay' => [
                            'kind' => 'boolean',
                        ],
                        'height' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'loop' => [
                            'kind' => 'boolean',
                        ],
                        'placeholder' => [
                            'kind' => 'reference',
                            'ref' => 'IIIFImage',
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
                                            'jsonSchema' => '{"allOf":[{"type":"string","pattern":"^([a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+\\/[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+=(([a-zA-Z0-9\\\\.\\\\-]+)|(\\".+\\")))*$"},{"pattern":"^video\\/"}]}',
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
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'video',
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
                        'sources',
                        'type',
                        'width',
                    ],
                ],
            ],
        ],
        'YouTubeVideo33' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption37',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'height' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'id' => [
                            'kind' => 'string',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'youtube',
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
                        'id',
                        'type',
                        'width',
                    ],
                ],
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Covers\Current\Get\ItemsItem;

final class CurrentItemsItemResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PoASnippet::class, \ElifeSDK\DTOs\Article\VoRSnippet::class, \ElifeSDK\Responses\OneOfCurrentItemsItemResponseVariant3\ItemsVariant3Response::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'ArticlePoASnippet',
        ],
        [
            'kind' => 'reference',
            'ref' => 'ArticleVoRSnippet',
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
                                    'ref' => 'ReviewedPreprintSnippet',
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
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'ArticlePoASnippet' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ArticleSnippet',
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
        'ArticleSnippet' => [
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
                    'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'ArticleVoRSnippet' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ArticleSnippet',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'HasElifeAssessment',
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
                            'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'AssetFile' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption',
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
        'Box' => [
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
                        'ref' => 'Content2',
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
        'Content' => [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'oneOf',
                    'branches' => [
                        [
                            'kind' => 'reference',
                            'ref' => 'Content2',
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'Box',
                        ],
                    ],
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Section',
                ],
            ],
        ],
        'Content2' => [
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
                    'ref' => 'Excerpt2',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Figshare',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Figure',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Image',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'GoogleMap',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'List2',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'MathML',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Paragraph',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Profile',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Question',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Quote',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Table',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Tweet',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Video',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'YouTubeVideo',
                ],
            ],
        ],
        'DOI' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$',
            ],
        ],
        'DateTimeISO8601WithNumericUTCTimezone2' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^....-..-..T..:..:..Z$',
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
        'Excerpt2' => [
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
                                'ref' => 'List2',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'MathML',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'Paragraph',
                            ],
                            [
                                'kind' => 'reference',
                                'ref' => 'Table',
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
        'Figure' => [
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
                                                'ref' => 'Image',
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
                                                    'ref' => 'AssetFile',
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
                                        'ref' => 'Table',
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
                                                    'ref' => 'AssetFile',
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
                                        'ref' => 'Video',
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
                                                    'ref' => 'AssetFile',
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
        'Footnote' => [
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
                                'ref' => 'Paragraph',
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
        'HasCaption' => [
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
        'HasElifeAssessment' => [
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
                                'ref' => 'Content',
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
        'Image' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption',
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
        'List2' => [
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
                                    'ref' => 'Content2',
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
        'Profile' => [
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
        'Question' => [
            'kind' => 'object',
            'properties' => [
                'answer' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Paragraph',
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
        'Quote' => [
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
                        'ref' => 'Paragraph',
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
        'ReviewedPreprintSnippet' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasElifeAssessment',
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
                            'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
                        ],
                        'reviewedDate' => [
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
                        'status' => [
                            'kind' => 'string',
                            'enum' => [
                                'final',
                                'reviewed',
                            ],
                        ],
                        'statusDate' => [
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
                            'ref' => 'DateTimeISO8601WithNumericUTCTimezone2',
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
        'Section' => [
            'kind' => 'object',
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Content',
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
        'Table' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption',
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
                                'ref' => 'Footnote',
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
        'Video' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption',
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
        'YouTubeVideo' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'HasCaption',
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

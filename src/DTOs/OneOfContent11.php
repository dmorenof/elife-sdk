<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent11 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Content11Variant1DTO::class, \ElifeSDK\DTOs\Section10::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Content12',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Box10',
                ],
            ],
        ],
        [
            'kind' => 'reference',
            'ref' => 'Section10',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'AssetFile15' => [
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
                    ],
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'File',
                ],
            ],
        ],
        'Box10' => [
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
                        'ref' => 'Content12',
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
        'Content11' => [
            'kind' => 'oneOf',
            'branches' => [
                [
                    'kind' => 'oneOf',
                    'branches' => [
                        [
                            'kind' => 'reference',
                            'ref' => 'Content12',
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'Box10',
                        ],
                    ],
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Section10',
                ],
            ],
        ],
        'Content12' => [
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
                    'ref' => 'Excerpt11',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Figure11',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'Image',
                ],
                [
                    'kind' => 'reference',
                    'ref' => 'List11',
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
        'Excerpt11' => [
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
                                'ref' => 'List11',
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
        'Figure11' => [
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
                                                    'ref' => 'AssetFile15',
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
                                                    'ref' => 'AssetFile15',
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
                                                    'ref' => 'AssetFile15',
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
        'List11' => [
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
                                    'ref' => 'Content12',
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
        'Section10' => [
            'kind' => 'object',
            'properties' => [
                'content' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Content11',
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

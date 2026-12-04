<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseReferencesResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfAllOfArticleVorResponseReferencesResponse2Variant1\Response2Variant1Response::class, \ElifeSDK\Responses\AllOfAllOfArticleVorResponseReferencesResponse2Variant2\Response2Variant2Response::class, \ElifeSDK\Responses\Response2Variant3Response::class, \ElifeSDK\Responses\Response2Variant4Response::class, \stdClass::class, \ElifeSDK\Responses\Response2Variant6Response::class, \ElifeSDK\Responses\Response2Variant7Response::class, \ElifeSDK\Responses\Response2Variant8Response::class, \ElifeSDK\Responses\Response2Variant9Response::class, \ElifeSDK\Responses\Response2Variant10Response::class, \ElifeSDK\Responses\Response2Variant11Response::class, \ElifeSDK\Responses\Response2Variant12Response::class, \ElifeSDK\Responses\Response2Variant13Response::class, \ElifeSDK\Responses\Response2Variant14Response::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'allOf',
                    'branches' => [
                        [
                            'kind' => 'object',
                            'rules' => [
                                'jsonSchema' => '{"anyOf":[{"required":["authors"]},{"required":["editors"]}]}',
                            ],
                            'properties' => [
                                'type' => [
                                    'kind' => 'string',
                                    'enum' => [
                                        'book',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'Book',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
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
                                'chapterTitle' => [
                                    'kind' => 'string',
                                    'rules' => [
                                        'minLength' => 1,
                                    ],
                                ],
                                'pages' => [
                                    'kind' => 'reference',
                                    'ref' => 'Pages',
                                ],
                                'type' => [
                                    'kind' => 'string',
                                    'enum' => [
                                        'book-chapter',
                                    ],
                                ],
                            ],
                            'required' => [
                                'chapterTitle',
                                'pages',
                            ],
                        ],
                        [
                            'kind' => 'reference',
                            'ref' => 'Book',
                        ],
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'authorsType' => [
                            'kind' => 'string',
                            'enum' => [
                                'authors',
                                'collaborators',
                                'sponsors',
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
                                'clinical-trial',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'authors',
                        'authorsType',
                        'title',
                        'uri',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'rules' => [
                        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
                    ],
                    'properties' => [
                        'articleTitle' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'conference' => [
                            'kind' => 'reference',
                            'ref' => 'Place',
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'pages' => [
                            'kind' => 'reference',
                            'ref' => 'Pages',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'conference-proceeding',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'articleTitle',
                        'authors',
                        'conference',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'anyOf',
            'rules' => [
                'schema' => true,
                'jsonSchema' => '{"allOf":[{"allOf":[{"properties":{"type":{"type":"string","enum":["data"]}}},{"anyOf":[{"properties":{"authors":{"type":"array","items":{"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]},"minItems":1},"authorsEtAl":{"type":"boolean"}},"required":["authors"]},{"properties":{"compilers":{"type":"array","items":{"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]},"minItems":1},"compilersEtAl":{"type":"boolean"}},"required":["compilers"]},{"properties":{"curators":{"type":"array","items":{"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]},"minItems":1},"curatorsEtAl":{"type":"boolean"}},"required":["curators"]}]},{"properties":{"title":{"type":"string","minLength":1},"source":{"type":"string","minLength":1},"dataId":{"type":"string","minLength":1},"assigningAuthority":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]},"specificUse":{"type":"string","enum":["analyzed","generated"]},"doi":{"type":"string","pattern":"^10[.][0-9]{4,}[^\\\\s\\"\\/<>]*\\/[^\\\\s\\"]+$"},"uri":{"type":"string","format":"uri"}},"required":["title","source"],"dependentRequired":{"doi":["uri"]}}]},{"type":"object","properties":{"id":{"type":"string","pattern":"^[^\\\\s]+$"},"type":{"type":"string"},"date":{"type":"string","pattern":"^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$"},"discriminator":{"type":"string","pattern":"^[a-z]+$"}},"required":["id","type","date"]}]}',
            ],
            'branches' => [
                [
                    'kind' => 'object',
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'properties' => [
                        'articleTitle' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'journal' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'pages' => [
                            'kind' => 'reference',
                            'ref' => 'Pages',
                        ],
                        'pmid' => [
                            'kind' => 'reference',
                            'ref' => 'PMID',
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'journal',
                            ],
                        ],
                        'volume' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'articleTitle',
                        'authors',
                        'journal',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'assignees' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'assigneesEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'country' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'inventors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'inventorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'number' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'patentType' => [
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
                                'patent',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'country',
                        'inventors',
                        'patentType',
                        'title',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'articleTitle' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'pages' => [
                            'kind' => 'reference',
                            'ref' => 'Pages',
                        ],
                        'periodical' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'periodical',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                        'volume' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'articleTitle',
                        'authors',
                        'pages',
                        'periodical',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'rules' => [
                        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
                    ],
                    'properties' => [
                        'articleTitle' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'source' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                        'type' => [
                            'kind' => 'string',
                            'enum' => [
                                'preprint',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'articleTitle',
                        'authors',
                        'source',
                        'uri',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'rules' => [
                        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
                    ],
                    'properties' => [
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'isbn' => [
                            'kind' => 'reference',
                            'ref' => 'ISBN',
                        ],
                        'pmid' => [
                            'kind' => 'reference',
                            'ref' => 'PMID',
                        ],
                        'publisher' => [
                            'kind' => 'reference',
                            'ref' => 'Place',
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
                                'report',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'authors',
                        'publisher',
                        'title',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'publisher' => [
                            'kind' => 'reference',
                            'ref' => 'Place',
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
                                'software',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                        'version' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'authors',
                        'publisher',
                        'title',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
        [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'object',
                    'rules' => [
                        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
                    ],
                    'properties' => [
                        'author' => [
                            'kind' => 'reference',
                            'ref' => 'Person',
                        ],
                        'doi' => [
                            'kind' => 'reference',
                            'ref' => 'DOI',
                        ],
                        'publisher' => [
                            'kind' => 'reference',
                            'ref' => 'Place',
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
                                'thesis',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'author',
                        'publisher',
                        'title',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'accessed' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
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
                                'web',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                        'website' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 1,
                            ],
                        ],
                    ],
                    'required' => [
                        'authors',
                        'title',
                        'uri',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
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
                        'authors' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Author',
                            ],
                        ],
                        'authorsEtAl' => [
                            'kind' => 'boolean',
                        ],
                        'details' => [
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
                                'unknown',
                            ],
                        ],
                        'uri' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'authors',
                        'title',
                    ],
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'date' => [
                            'kind' => 'reference',
                            'ref' => 'PartialDate',
                        ],
                        'discriminator' => [
                            'kind' => 'string',
                            'rules' => [
                                'pattern' => '^[a-z]+$',
                            ],
                        ],
                        'id' => [
                            'kind' => 'reference',
                            'ref' => 'HTMLID',
                        ],
                        'type' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'date',
                        'id',
                        'type',
                    ],
                ],
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Address' => [
            'kind' => 'object',
            'properties' => [
                'components' => [
                    'kind' => 'reference',
                    'ref' => 'AddressComponents',
                ],
                'formatted' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
            ],
            'required' => [
                'components',
                'formatted',
            ],
        ],
        'AddressComponents' => [
            'kind' => 'object',
            'rules' => [
                'minProperties' => 1,
            ],
            'properties' => [
                'area' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
                'country' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'locality' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
                'postalCode' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'streetAddress' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
            ],
        ],
        'Author' => [
            'kind' => 'anyOf',
            'rules' => [
                'schema' => true,
                'jsonSchema' => '{"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}',
            ],
            'branches' => [
                [
                    'kind' => 'object',
                ],
            ],
        ],
        'Book' => [
            'kind' => 'object',
            'properties' => [
                'authors' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Author',
                    ],
                ],
                'authorsEtAl' => [
                    'kind' => 'boolean',
                ],
                'bookTitle' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'doi' => [
                    'kind' => 'reference',
                    'ref' => 'DOI',
                ],
                'edition' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
                'editors' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Author',
                    ],
                ],
                'editorsEtAl' => [
                    'kind' => 'boolean',
                ],
                'isbn' => [
                    'kind' => 'reference',
                    'ref' => 'ISBN',
                ],
                'pmid' => [
                    'kind' => 'reference',
                    'ref' => 'PMID',
                ],
                'publisher' => [
                    'kind' => 'reference',
                    'ref' => 'Place',
                ],
                'volume' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 1,
                    ],
                ],
            ],
            'required' => [
                'bookTitle',
                'publisher',
            ],
        ],
        'DOI' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$',
            ],
        ],
        'HTMLID' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[^\\s]+$',
            ],
        ],
        'ISBN' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^(?=[0-9X]{10}$|(?=(?:[0-9]+[-]){3})[-0-9X]{13}$|97[89][0-9]{10}$|(?=(?:[0-9]+[-]){4})[-0-9]{17}$)(?:97[89][-]?)?[0-9]{1,5}[-]?[0-9]+[-]?[0-9]+[-]?[0-9X]$',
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
        'PMID' => [
            'kind' => 'integer',
            'rules' => [
                'minimum' => 1,
            ],
        ],
        'Pages' => [
            'kind' => 'oneOf',
            'branches' => [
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
            ],
        ],
        'PartialDate' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$',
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
        'Place' => [
            'kind' => 'object',
            'properties' => [
                'address' => [
                    'kind' => 'reference',
                    'ref' => 'Address',
                ],
                'name' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'string',
                        'rules' => [
                            'minLength' => 1,
                        ],
                    ],
                ],
            ],
            'required' => [
                'name',
            ],
        ],
    ];
}

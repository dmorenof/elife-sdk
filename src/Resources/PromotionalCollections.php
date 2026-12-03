<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class PromotionalCollections extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/promotional-collections',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\PromotionalCollections\\Get',
        'responseMediaType' => 'application/vnd.elife.promotional-collection-list+json;version=1',
        'querySerialization' => [
            'containing[]' => 'multi',
            'subject[]' => 'multi',
        ],
    ];

    /**
     * Get a list of promotional collections, sorted by date.
     */
    public function get(?\ElifeSDK\GetParams\PromotionalCollections $params = null): \ElifeSDK\Responses\PromotionalCollections\Get
    {
        /** @var \ElifeSDK\Responses\PromotionalCollections\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/promotional-collections/{id}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
            410 => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
            410 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\PromotionalCollections\\ById\\Get\\PromotionalCollectionsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.promotional-collection+json;version=2',
    ];

    /**
     * Get a promotional collection.
     */
    public function getById(string $id): \ElifeSDK\Responses\PromotionalCollections\ById\Get\PromotionalCollectionsByIdResponse
    {
        /** @var \ElifeSDK\Responses\PromotionalCollections\ById\Get\PromotionalCollectionsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

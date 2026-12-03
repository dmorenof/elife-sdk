<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Collections extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/collections',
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
        'responseType' => '\\ElifeSDK\\Responses\\Collections\\Get',
        'responseMediaType' => 'application/vnd.elife.collection-list+json;version=1',
        'querySerialization' => [
            'containing[]' => 'multi',
            'subject[]' => 'multi',
        ],
    ];

    /**
     * Get a list of collections, sorted by date.
     */
    public function get(?\ElifeSDK\GetParams\Collections $params = null): \ElifeSDK\Responses\Collections\Get
    {
        /** @var \ElifeSDK\Responses\Collections\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/collections/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Collections\\ById\\Get\\CollectionsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.collection+json;version=3',
    ];

    /**
     * Get a collection.
     */
    public function getById(string $id): \ElifeSDK\Responses\Collections\ById\Get\CollectionsByIdResponse
    {
        /** @var \ElifeSDK\Responses\Collections\ById\Get\CollectionsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

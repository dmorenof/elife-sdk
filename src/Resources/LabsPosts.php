<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class LabsPosts extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/labs-posts',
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
        'responseType' => '\\ElifeSDK\\Responses\\LabsPosts\\Get',
        'responseMediaType' => 'application/vnd.elife.labs-post-list+json;version=1',
    ];

    /**
     * Get a list of labs posts, sorted by publication date.
     */
    public function get(?\ElifeSDK\GetParams\LabsPosts $params = null): \ElifeSDK\Responses\LabsPosts\Get
    {
        /** @var \ElifeSDK\Responses\LabsPosts\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/labs-posts/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\LabsPosts\\ById\\Get\\LabsPostsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.labs-post+json;version=2',
    ];

    /**
     * Get an post.
     */
    public function getById(string $id): \ElifeSDK\Responses\LabsPosts\ById\Get\LabsPostsByIdResponse
    {
        /** @var \ElifeSDK\Responses\LabsPosts\ById\Get\LabsPostsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Articles extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/articles',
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
        'responseType' => '\\ElifeSDK\\Responses\\Articles\\Get',
        'responseMediaType' => 'application/vnd.elife.article-list+json;version=1',
    ];

    /**
     * Get a list of articles, sorted by date.
     */
    public function get(?\ElifeSDK\GetParams\Articles $params = null): \ElifeSDK\Responses\Articles\Get
    {
        /** @var \ElifeSDK\Responses\Articles\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/articles/{id}',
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
        'responseTypes' => [
            200 => [
                'type' => null,
                'schemaNullable' => false,
                'alternatives' => [
                    [
                        'type' => '\\ElifeSDK\\Responses\\Articles\\ById\\Get\\ArticlePoaResponse',
                        'schemaNullable' => false,
                        'mediaType' => 'application/vnd.elife.article-poa+json;version=4',
                        'encoding' => 'json',
                    ],
                    [
                        'type' => '\\ElifeSDK\\Responses\\Articles\\ById\\Get\\ArticleVorResponse',
                        'schemaNullable' => false,
                        'mediaType' => 'application/vnd.elife.article-vor+json;version=8',
                        'encoding' => 'json',
                    ],
                ],
            ],
        ],
    ];

    /**
     * Get an article.
     */
    public function getById(int $id): \ElifeSDK\Responses\Articles\ById\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Get\ArticleVorResponse
    {
        /** @var \ElifeSDK\Responses\Articles\ById\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Get\ArticleVorResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

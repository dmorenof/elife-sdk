<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class BlogArticles extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/blog-articles',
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
        'responseType' => '\\ElifeSDK\\Responses\\BlogArticles\\Get',
        'responseMediaType' => 'application/vnd.elife.blog-article-list+json;version=1',
        'querySerialization' => [
            'subject[]' => 'multi',
        ],
    ];

    /**
     * Get a list of articles, sorted by publication date.
     */
    public function get(?\ElifeSDK\GetParams\BlogArticles $params = null): \ElifeSDK\Responses\BlogArticles\Get
    {
        /** @var \ElifeSDK\Responses\BlogArticles\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/blog-articles/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\BlogArticles\\ById\\Get\\BlogArticlesByIdResponse',
        'responseMediaType' => 'application/vnd.elife.blog-article+json;version=2',
    ];

    /**
     * Get an article.
     */
    public function getById(string $id): \ElifeSDK\Responses\BlogArticles\ById\Get\BlogArticlesByIdResponse
    {
        /** @var \ElifeSDK\Responses\BlogArticles\ById\Get\BlogArticlesByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

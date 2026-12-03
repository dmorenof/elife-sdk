<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Articles\ById;

final class Versions extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/articles/{id}/versions',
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
        'responseType' => '\\ElifeSDK\\Responses\\Articles\\ById\\Versions\\Get',
        'responseValidation' => [
            'jsonSchema' => '{"dependentRequired":{"received":["accepted"],"accepted":["received"]}}',
        ],
        'responseMediaType' => 'application/vnd.elife.article-history+json;version=2',
    ];

    /**
     * Get an article history.
     */
    public function get(int $id): \ElifeSDK\Responses\Articles\ById\Versions\Get
    {
        /** @var \ElifeSDK\Responses\Articles\ById\Versions\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['id' => $id]);
        return $result;
    }

    private const array GET_BY_VERSION = [
        'method' => 'GET',
        'path' => '/articles/{id}/versions/{version}',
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
                        'type' => '\\ElifeSDK\\Responses\\Articles\\ById\\Versions\\ByVersion\\Get\\ArticlePoaResponse',
                        'schemaNullable' => false,
                        'mediaType' => 'application/vnd.elife.article-poa+json;version=4',
                        'encoding' => 'json',
                    ],
                    [
                        'type' => '\\ElifeSDK\\Responses\\Articles\\ById\\Versions\\ByVersion\\Get\\ArticleVorResponse',
                        'schemaNullable' => false,
                        'mediaType' => 'application/vnd.elife.article-vor+json;version=8',
                        'encoding' => 'json',
                    ],
                ],
            ],
        ],
        'validation' => [
            'version' => [
                'minimum' => 1,
            ],
        ],
    ];

    /**
     * Get an article.
     */
    public function getByVersion(\ElifeSDK\PathParams\Articles\ById\Versions\ByVersion $identifier): \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticleVorResponse
    {
        /** @var \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticleVorResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_VERSION), path: $identifier);
        return $result;
    }
}

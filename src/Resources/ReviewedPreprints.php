<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class ReviewedPreprints extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/reviewed-preprints',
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
        'responseType' => '\\ElifeSDK\\Responses\\ReviewedPreprints\\Get',
        'responseMediaType' => 'application/vnd.elife.reviewed-preprint-list+json;version=1',
    ];

    /**
     * Get a list of Reviewed preprints, sorted by date.
     */
    public function get(?\ElifeSDK\GetParams\ReviewedPreprints $params = null): \ElifeSDK\Responses\ReviewedPreprints\Get
    {
        /** @var \ElifeSDK\Responses\ReviewedPreprints\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/reviewed-preprints/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\ReviewedPreprints\\ById\\Get\\ReviewedPreprintsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.reviewed-preprint+json;version=1',
    ];

    /**
     * Get a reviewed preprint.
     */
    public function getById(string $id): \ElifeSDK\Responses\ReviewedPreprints\ById\Get\ReviewedPreprintsByIdResponse
    {
        /** @var \ElifeSDK\Responses\ReviewedPreprints\ById\Get\ReviewedPreprintsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

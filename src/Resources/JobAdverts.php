<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class JobAdverts extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/job-adverts',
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
        'responseType' => '\\ElifeSDK\\Responses\\JobAdverts\\Get',
        'responseMediaType' => 'application/vnd.elife.job-advert-list+json;version=1',
    ];

    /**
     * Get a list of job adverts, sorted by publication date.
     */
    public function get(?\ElifeSDK\GetParams\JobAdverts $params = null): \ElifeSDK\Responses\JobAdverts\Get
    {
        /** @var \ElifeSDK\Responses\JobAdverts\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/job-adverts/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\JobAdverts\\ById\\Get\\JobAdvertsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.job-advert+json;version=1',
    ];

    /**
     * Get a job advert.
     */
    public function getById(string $id): \ElifeSDK\Responses\JobAdverts\ById\Get\JobAdvertsByIdResponse
    {
        /** @var \ElifeSDK\Responses\JobAdverts\ById\Get\JobAdvertsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Interviews extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/interviews',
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
        'responseType' => '\\ElifeSDK\\Responses\\Interviews\\Get',
        'responseMediaType' => 'application/vnd.elife.interview-list+json;version=1',
    ];

    /**
     * Get a list of interviews, sorted by publication date.
     */
    public function get(?\ElifeSDK\GetParams\Interviews $params = null): \ElifeSDK\Responses\Interviews\Get
    {
        /** @var \ElifeSDK\Responses\Interviews\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/interviews/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Interviews\\ById\\Get\\InterviewsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.interview+json;version=2',
    ];

    /**
     * Get an interview.
     */
    public function getById(string $id): \ElifeSDK\Responses\Interviews\ById\Get\InterviewsByIdResponse
    {
        /** @var \ElifeSDK\Responses\Interviews\ById\Get\InterviewsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

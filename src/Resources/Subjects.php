<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Subjects extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/subjects',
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
        'responseType' => '\\ElifeSDK\\Responses\\Subjects\\Get',
        'responseMediaType' => 'application/vnd.elife.subject-list+json;version=1',
    ];

    /**
     * Get a list of subjects, sorted by name.
     */
    public function get(?\ElifeSDK\GetParams\Subjects $params = null): \ElifeSDK\Responses\Subjects\Get
    {
        /** @var \ElifeSDK\Responses\Subjects\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/subjects/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Subjects\\ById\\Get\\SubjectsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.subject+json;version=1',
    ];

    /**
     * Get a subject.
     */
    public function getById(string $id): \ElifeSDK\Responses\Subjects\ById\Get\SubjectsByIdResponse
    {
        /** @var \ElifeSDK\Responses\Subjects\ById\Get\SubjectsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

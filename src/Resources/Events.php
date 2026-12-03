<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Events extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/events',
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
        'responseType' => '\\ElifeSDK\\Responses\\Events\\Get',
        'responseMediaType' => 'application/vnd.elife.event-list+json;version=1',
    ];

    /**
     * Get a list of events, sorted by start date.
     */
    public function get(?\ElifeSDK\GetParams\Events $params = null): \ElifeSDK\Responses\Events\Get
    {
        /** @var \ElifeSDK\Responses\Events\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/events/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Events\\ById\\Get\\EventsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.event+json;version=2',
    ];

    /**
     * Get an event.
     */
    public function getById(string $id): \ElifeSDK\Responses\Events\ById\Get\EventsByIdResponse
    {
        /** @var \ElifeSDK\Responses\Events\ById\Get\EventsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

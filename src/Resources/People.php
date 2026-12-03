<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class People extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/people',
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
        'responseType' => '\\ElifeSDK\\Responses\\People\\Get',
        'responseMediaType' => 'application/vnd.elife.person-list+json;version=1',
        'querySerialization' => [
            'subject[]' => 'multi',
            'type[]' => 'multi',
        ],
    ];

    /**
     * Get a list of people, sorted by surname then given name.
     */
    public function get(?\ElifeSDK\GetParams\People $params = null): \ElifeSDK\Responses\People\Get
    {
        /** @var \ElifeSDK\Responses\People\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/people/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\People\\ById\\Get\\PeopleByIdResponse',
        'responseMediaType' => 'application/vnd.elife.person+json;version=1',
    ];

    /**
     * Get a person.
     */
    public function getById(string $id): \ElifeSDK\Responses\People\ById\Get\PeopleByIdResponse
    {
        /** @var \ElifeSDK\Responses\People\ById\Get\PeopleByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

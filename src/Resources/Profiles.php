<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Profiles extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/profiles',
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
        'responseType' => '\\ElifeSDK\\Responses\\Profiles\\Get',
        'responseMediaType' => 'application/vnd.elife.profile-list+json;version=1',
    ];

    /**
     * Get a list of profiles, sorted by surname then given name.
     */
    public function get(?\ElifeSDK\GetParams\Profiles $params = null): \ElifeSDK\Responses\Profiles\Get
    {
        /** @var \ElifeSDK\Responses\Profiles\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/profiles/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Profiles\\ById\\Get\\ProfilesByIdResponse',
        'responseMediaType' => 'application/vnd.elife.profile+json;version=1',
    ];

    /**
     * Get a profile.
     */
    public function getById(string $id): \ElifeSDK\Responses\Profiles\ById\Get\ProfilesByIdResponse
    {
        /** @var \ElifeSDK\Responses\Profiles\ById\Get\ProfilesByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

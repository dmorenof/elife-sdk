<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class PressPackages extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/press-packages',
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
        'responseType' => '\\ElifeSDK\\Responses\\PressPackages\\Get',
        'responseMediaType' => 'application/vnd.elife.press-package-list+json;version=1',
        'querySerialization' => [
            'subject[]' => 'multi',
        ],
    ];

    /**
     * Get a list of press packages, sorted by publication date.
     */
    public function get(?\ElifeSDK\GetParams\PressPackages $params = null): \ElifeSDK\Responses\PressPackages\Get
    {
        /** @var \ElifeSDK\Responses\PressPackages\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/press-packages/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\PressPackages\\ById\\Get\\PressPackagesByIdResponse',
        'responseMediaType' => 'application/vnd.elife.press-package+json;version=4',
    ];

    /**
     * Get a press package.
     */
    public function getById(string $id): \ElifeSDK\Responses\PressPackages\ById\Get\PressPackagesByIdResponse
    {
        /** @var \ElifeSDK\Responses\PressPackages\ById\Get\PressPackagesByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

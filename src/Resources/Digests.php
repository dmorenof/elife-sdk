<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Digests extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/digests',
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
        'responseType' => '\\ElifeSDK\\Responses\\Digests\\Get',
        'responseMediaType' => 'application/vnd.elife.digest-list+json;version=1',
    ];

    /**
     * Get a list of digests, sorted by start date.
     */
    public function get(?\ElifeSDK\GetParams\Digests $params = null): \ElifeSDK\Responses\Digests\Get
    {
        /** @var \ElifeSDK\Responses\Digests\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/digests/{id}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Digests\\ById\\Get\\DigestsByIdResponse',
        'responseMediaType' => 'application/vnd.elife.digest+json;version=1',
    ];

    /**
     * Get a digest.
     */
    public function getById(string $id): \ElifeSDK\Responses\Digests\ById\Get\DigestsByIdResponse
    {
        /** @var \ElifeSDK\Responses\Digests\ById\Get\DigestsByIdResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }

    private const array PUT_BY_ID = [
        'method' => 'PUT',
        'path' => '/digests/{id}',
        'security' => [
            [
                'api-key' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'errors' => [
            400 => '\\ElifeSDK\\Responses\\Errors\\Digests\\ById\\PutStatus400Response',
            403 => '\\ElifeSDK\\Responses\\Errors\\Digests\\ById\\PutStatus403Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Digests\\ById\\PutStatus400Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
            403 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Digests\\ById\\PutStatus403Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'requestMediaType' => 'application/vnd.elife.digest+json;version=1',
        'requestBody' => [
            'type' => '\\ElifeSDK\\Requests\\Put\\Digests\\By\\IdBodyRequest',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Upsert a digest.
     */
    public function putById(string $id, \ElifeSDK\Requests\Put\Digests\By\IdBodyRequest $payload): void
    {
        $this->executeBody(self::operation(self::PUT_BY_ID), $payload, path: ['id' => $id]);
        return;
    }
}

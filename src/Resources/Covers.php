<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Covers extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/covers',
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
        'responseType' => '\\ElifeSDK\\Responses\\Covers\\Get',
        'responseMediaType' => 'application/vnd.elife.cover-list+json;version=1',
    ];

    /**
     * Get a list of covers.
     */
    public function get(?\ElifeSDK\GetParams\Covers $params = null): \ElifeSDK\Responses\Covers\Get
    {
        /** @var \ElifeSDK\Responses\Covers\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}

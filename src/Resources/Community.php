<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Community extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/community',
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
        'responseType' => '\\ElifeSDK\\Responses\\Community\\Get',
        'responseMediaType' => 'application/vnd.elife.community-list+json;version=1',
        'querySerialization' => [
            'subject[]' => 'multi',
        ],
    ];

    /**
     * Get a list of community-relevant content, sorted by date.
     */
    public function get(?\ElifeSDK\GetParams\Community $params = null): \ElifeSDK\Responses\Community\Get
    {
        /** @var \ElifeSDK\Responses\Community\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}

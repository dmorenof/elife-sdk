<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Highlights extends \ElifeSDK\Client
{
    private const array GET_BY_LIST_RESOURCE = [
        'method' => 'GET',
        'path' => '/highlights/{list}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Highlights\\ByListResource\\Get',
        'responseMediaType' => 'application/vnd.elife.highlight-list+json;version=3',
    ];

    /**
     * Get highlights list.
     */
    public function getByListResource(string $list_, ?\ElifeSDK\GetParams\Highlights\ByListResource $params = null): \ElifeSDK\Responses\Highlights\ByListResource\Get
    {
        /** @var \ElifeSDK\Responses\Highlights\ByListResource\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_LIST_RESOURCE), path: ['list' => $list_], parameters: $params);
        return $result;
    }
}

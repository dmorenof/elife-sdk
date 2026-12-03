<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Highlights\ByListResource;

final class Current extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/highlights/{list}/current',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\Highlights\\ByListResource\\Current\\Get',
        'responseMediaType' => 'application/vnd.elife.highlight-list+json;version=3',
    ];

    /**
     * Get a list of current highlights.
     */
    public function get(string $list_): \ElifeSDK\Responses\Highlights\ByListResource\Current\Get
    {
        /** @var \ElifeSDK\Responses\Highlights\ByListResource\Current\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['list' => $list_]);
        return $result;
    }
}

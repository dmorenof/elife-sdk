<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Covers;

final class Current extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/covers/current',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\Covers\\Current\\Get',
        'responseMediaType' => 'application/vnd.elife.cover-list+json;version=1',
    ];

    /**
     * Get a list of current covers.
     */
    public function get(): \ElifeSDK\Responses\Covers\Current\Get
    {
        /** @var \ElifeSDK\Responses\Covers\Current\Get $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}

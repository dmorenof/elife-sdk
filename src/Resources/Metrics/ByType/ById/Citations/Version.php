<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Metrics\ByType\ById\Citations;

final class Version extends \ElifeSDK\Client
{
    private const array GET_BY_VERSION = [
        'method' => 'GET',
        'path' => '/metrics/{type}/{id}/citations/version/{version}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Collections\\Metrics\\ByType\\ById\\Citations\\Version\\ByVersion\\Get\\VersionByVersionCollection',
        'responseValidation' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'responseMediaType' => 'application/vnd.elife.metric-citations+json;version=1',
        'validation' => [
            'version' => [
                'minimum' => 1,
            ],
        ],
    ];

    /**
     * Get citation metrics for an article version
     */
    public function getByVersion(\ElifeSDK\PathParams\Metrics\ByType\ById\Citations\Version\ByVersion $identifier): \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionCollection
    {
        /** @var \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionCollection $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_VERSION), path: $identifier);
        return $result;
    }
}

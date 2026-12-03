<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Metrics\ByType\ById;

final class Citations extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/metrics/{type}/{id}/citations',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Collections\\Metrics\\ByType\\ById\\Citations\\Get\\ByIdCitationsCollection',
        'responseValidation' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'responseMediaType' => 'application/vnd.elife.metric-citations+json;version=1',
    ];

    /**
     * Get citation metrics for a piece of content
     */
    public function get(\ElifeSDK\PathParams\Metrics\ByType\ById\Citations $identifier): \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Get\ByIdCitationsCollection
    {
        /** @var \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Get\ByIdCitationsCollection $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier);
        return $result;
    }
}

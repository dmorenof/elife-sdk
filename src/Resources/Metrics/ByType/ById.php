<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Metrics\ByType;

final class ById extends \ElifeSDK\Client
{
    private const array GET_BY_METRIC = [
        'method' => 'GET',
        'path' => '/metrics/{type}/{id}/{metric}',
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
        'responseType' => '\\ElifeSDK\\Responses\\Metrics\\ByType\\ById\\ByMetric\\Get',
        'responseMediaType' => 'application/vnd.elife.metric-time-period+json;version=1',
    ];

    /**
     * Get a metric for a piece of content
     */
    public function getByMetric(\ElifeSDK\PathParams\Metrics\ByType\ById\ByMetric $identifier, ?\ElifeSDK\GetParams\Metrics\ByType\ById\ByMetric $params = null): \ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get
    {
        /** @var \ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_METRIC), path: $identifier, parameters: $params);
        return $result;
    }
}

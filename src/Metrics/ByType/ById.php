<?php

declare(strict_types=1);

namespace ElifeSDK\Metrics\ByType;

final class ById extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /metrics/{type}/{id}/{metric} [operationId: get.metrics.by.type.by.id.by.metric] */
    /**
     * Get a metric for a piece of content
     */
    public static function getByMetric(\ElifeSDK\PathParams\Metrics\ByType\ById\ByMetric $identifier, ?\ElifeSDK\GetParams\Metrics\ByType\ById\ByMetric $params = null): \ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Metrics\ByType\ById::class)->getByMetric($identifier, $params);
    }
}

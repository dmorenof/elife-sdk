<?php

declare(strict_types=1);

namespace ElifeSDK\Metrics\ByType\ById\Citations;

final class Version extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /metrics/{type}/{id}/citations/version/{version} [operationId: get.metrics.by.type.by.id.citations.version.by.version] */
    /**
     * Get citation metrics for an article version
     */
    public static function getByVersion(\ElifeSDK\PathParams\Metrics\ByType\ById\Citations\Version\ByVersion $identifier): \ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionCollection
    {
        return self::client()->resource(\ElifeSDK\Resources\Metrics\ByType\ById\Citations\Version::class)->getByVersion($identifier);
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Recommendations;

final class ByType extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /recommendations/{type}/{id} [operationId: get.recommendations.by.type.by.id] */
    /**
     * Get a list of recommendations.
     */
    public static function getById(\ElifeSDK\PathParams\Recommendations\ByType\ById $identifier, ?\ElifeSDK\GetParams\Recommendations\ByType\ById $params = null): \ElifeSDK\Responses\Recommendations\ByType\ById\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Recommendations\ByType::class)->getById($identifier, $params);
    }
}

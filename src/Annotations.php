<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Annotations extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /annotations [operationId: get.annotations] */
    /**
     * Get a list of annotations, sorted by date.
     */
    public static function get(\ElifeSDK\GetParams\Annotations $params): \ElifeSDK\Responses\Annotations\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Annotations::class)->get($params);
    }
}

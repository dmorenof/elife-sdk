<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Covers extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /covers [operationId: get.covers] */
    /**
     * Get a list of covers.
     */
    public static function get(?\ElifeSDK\GetParams\Covers $params = null): \ElifeSDK\Responses\Covers\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Covers::class)->get($params);
    }
}

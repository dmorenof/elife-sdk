<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Community extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /community [operationId: get.community] */
    /**
     * Get a list of community-relevant content, sorted by date.
     */
    public static function get(?\ElifeSDK\GetParams\Community $params = null): \ElifeSDK\Responses\Community\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Community::class)->get($params);
    }
}

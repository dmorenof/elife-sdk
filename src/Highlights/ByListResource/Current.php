<?php

declare(strict_types=1);

namespace ElifeSDK\Highlights\ByListResource;

final class Current extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /highlights/{list}/current [operationId: get.highlights.by.list.current] */
    /**
     * Get a list of current highlights.
     */
    public static function get(string $list_): \ElifeSDK\Responses\Highlights\ByListResource\Current\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Highlights\ByListResource\Current::class)->get($list_);
    }
}

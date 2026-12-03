<?php

declare(strict_types=1);

namespace ElifeSDK\Covers;

final class Current extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /covers/current [operationId: get.covers.current] */
    /**
     * Get a list of current covers.
     */
    public static function get(): \ElifeSDK\Responses\Covers\Current\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Covers\Current::class)->get();
    }
}

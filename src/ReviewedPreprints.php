<?php

declare(strict_types=1);

namespace ElifeSDK;

final class ReviewedPreprints extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /reviewed-preprints [operationId: get.reviewed-preprints] */
    /**
     * Get a list of Reviewed preprints, sorted by date.
     */
    public static function get(?\ElifeSDK\GetParams\ReviewedPreprints $params = null): \ElifeSDK\Responses\ReviewedPreprints\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\ReviewedPreprints::class)->get($params);
    }

    /** GET /reviewed-preprints/{id} [operationId: get.reviewed-preprints.by.id] */
    /**
     * Get a reviewed preprint.
     */
    public static function getById(string $id): \ElifeSDK\Responses\ReviewedPreprints\ById\Get\ReviewedPreprintsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\ReviewedPreprints::class)->getById($id);
    }
}

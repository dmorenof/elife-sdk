<?php

declare(strict_types=1);

namespace ElifeSDK;

final class LabsPosts extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /labs-posts [operationId: get.labs-posts] */
    /**
     * Get a list of labs posts, sorted by publication date.
     */
    public static function get(?\ElifeSDK\GetParams\LabsPosts $params = null): \ElifeSDK\Responses\LabsPosts\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\LabsPosts::class)->get($params);
    }

    /** GET /labs-posts/{id} [operationId: get.labs-posts.by.id] */
    /**
     * Get an post.
     */
    public static function getById(string $id): \ElifeSDK\Responses\LabsPosts\ById\Get\LabsPostsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\LabsPosts::class)->getById($id);
    }
}

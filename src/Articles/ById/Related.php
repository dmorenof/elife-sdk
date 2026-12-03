<?php

declare(strict_types=1);

namespace ElifeSDK\Articles\ById;

final class Related extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /articles/{id}/related [operationId: get.articles.by.id.related] */
    /**
     * Get related articles.
     */
    public static function get(int $id): \ElifeSDK\Collections\Articles\ById\Related\Get\ByIdRelatedCollection
    {
        return self::client()->resource(\ElifeSDK\Resources\Articles\ById\Related::class)->get($id);
    }
}

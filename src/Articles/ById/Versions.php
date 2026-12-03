<?php

declare(strict_types=1);

namespace ElifeSDK\Articles\ById;

final class Versions extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /articles/{id}/versions [operationId: get.articles.by.id.versions] */
    /**
     * Get an article history.
     */
    public static function get(int $id): \ElifeSDK\Responses\Articles\ById\Versions\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Articles\ById\Versions::class)->get($id);
    }

    /** GET /articles/{id}/versions/{version} [operationId: get.articles.by.id.versions.by.version] */
    /**
     * Get an article.
     */
    public static function getByVersion(\ElifeSDK\PathParams\Articles\ById\Versions\ByVersion $identifier): \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\ArticleVorResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Articles\ById\Versions::class)->getByVersion($identifier);
    }
}

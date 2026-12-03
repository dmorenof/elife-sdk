<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Articles extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /articles [operationId: get.articles] */
    /**
     * Get a list of articles, sorted by date.
     */
    public static function get(?\ElifeSDK\GetParams\Articles $params = null): \ElifeSDK\Responses\Articles\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Articles::class)->get($params);
    }

    /** GET /articles/{id} [operationId: get.articles.by.id] */
    /**
     * Get an article.
     */
    public static function getById(int $id): \ElifeSDK\Responses\Articles\ById\Get\ArticlePoaResponse|\ElifeSDK\Responses\Articles\ById\Get\ArticleVorResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Articles::class)->getById($id);
    }
}

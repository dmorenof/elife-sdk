<?php

declare(strict_types=1);

namespace ElifeSDK;

final class BlogArticles extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /blog-articles [operationId: get.blog-articles] */
    /**
     * Get a list of articles, sorted by publication date.
     */
    public static function get(?\ElifeSDK\GetParams\BlogArticles $params = null): \ElifeSDK\Responses\BlogArticles\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\BlogArticles::class)->get($params);
    }

    /** GET /blog-articles/{id} [operationId: get.blog-articles.by.id] */
    /**
     * Get an article.
     */
    public static function getById(string $id): \ElifeSDK\Responses\BlogArticles\ById\Get\BlogArticlesByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\BlogArticles::class)->getById($id);
    }
}

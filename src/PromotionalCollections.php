<?php

declare(strict_types=1);

namespace ElifeSDK;

final class PromotionalCollections extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /promotional-collections [operationId: get.promotional-collections] */
    /**
     * Get a list of promotional collections, sorted by date.
     */
    public static function get(?\ElifeSDK\GetParams\PromotionalCollections $params = null): \ElifeSDK\Responses\PromotionalCollections\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\PromotionalCollections::class)->get($params);
    }

    /** GET /promotional-collections/{id} [operationId: get.promotional-collections.by.id] */
    /**
     * Get a promotional collection.
     */
    public static function getById(string $id): \ElifeSDK\Responses\PromotionalCollections\ById\Get\PromotionalCollectionsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\PromotionalCollections::class)->getById($id);
    }
}

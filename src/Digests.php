<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Digests extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /digests [operationId: get.digests] */
    /**
     * Get a list of digests, sorted by start date.
     */
    public static function get(?\ElifeSDK\GetParams\Digests $params = null): \ElifeSDK\Responses\Digests\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Digests::class)->get($params);
    }

    /** GET /digests/{id} [operationId: get.digests.by.id] */
    /**
     * Get a digest.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Digests\ById\Get\DigestsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Digests::class)->getById($id);
    }

    /** PUT /digests/{id} [operationId: put.digests.by.id] */
    /**
     * Upsert a digest.
     */
    public static function putById(string $id, \ElifeSDK\Requests\Put\Digests\By\IdBodyRequest $payload): void
    {
        self::client()->resource(\ElifeSDK\Resources\Digests::class)->putById($id, $payload);
    }
}

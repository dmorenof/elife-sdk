<?php

declare(strict_types=1);

namespace ElifeSDK;

final class JobAdverts extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /job-adverts [operationId: get.job-adverts] */
    /**
     * Get a list of job adverts, sorted by publication date.
     */
    public static function get(?\ElifeSDK\GetParams\JobAdverts $params = null): \ElifeSDK\Responses\JobAdverts\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\JobAdverts::class)->get($params);
    }

    /** GET /job-adverts/{id} [operationId: get.job-adverts.by.id] */
    /**
     * Get a job advert.
     */
    public static function getById(string $id): \ElifeSDK\Responses\JobAdverts\ById\Get\JobAdvertsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\JobAdverts::class)->getById($id);
    }
}

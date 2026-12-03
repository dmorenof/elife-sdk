<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Profiles extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /profiles [operationId: get.profiles] */
    /**
     * Get a list of profiles, sorted by surname then given name.
     */
    public static function get(?\ElifeSDK\GetParams\Profiles $params = null): \ElifeSDK\Responses\Profiles\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Profiles::class)->get($params);
    }

    /** GET /profiles/{id} [operationId: get.profiles.by.id] */
    /**
     * Get a profile.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Profiles\ById\Get\ProfilesByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Profiles::class)->getById($id);
    }
}

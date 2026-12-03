<?php

declare(strict_types=1);

namespace ElifeSDK;

final class People extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /people [operationId: get.people] */
    /**
     * Get a list of people, sorted by surname then given name.
     */
    public static function get(?\ElifeSDK\GetParams\People $params = null): \ElifeSDK\Responses\People\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\People::class)->get($params);
    }

    /** GET /people/{id} [operationId: get.people.by.id] */
    /**
     * Get a person.
     */
    public static function getById(string $id): \ElifeSDK\Responses\People\ById\Get\PeopleByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\People::class)->getById($id);
    }
}

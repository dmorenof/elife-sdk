<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Events extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /events [operationId: get.events] */
    /**
     * Get a list of events, sorted by start date.
     */
    public static function get(?\ElifeSDK\GetParams\Events $params = null): \ElifeSDK\Responses\Events\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Events::class)->get($params);
    }

    /** GET /events/{id} [operationId: get.events.by.id] */
    /**
     * Get an event.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Events\ById\Get\EventsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Events::class)->getById($id);
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK;

final class Subjects extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /subjects [operationId: get.subjects] */
    /**
     * Get a list of subjects, sorted by name.
     */
    public static function get(?\ElifeSDK\GetParams\Subjects $params = null): \ElifeSDK\Responses\Subjects\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Subjects::class)->get($params);
    }

    /** GET /subjects/{id} [operationId: get.subjects.by.id] */
    /**
     * Get a subject.
     */
    public static function getById(string $id): \ElifeSDK\Responses\Subjects\ById\Get\SubjectsByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\Subjects::class)->getById($id);
    }
}

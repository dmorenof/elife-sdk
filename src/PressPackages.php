<?php

declare(strict_types=1);

namespace ElifeSDK;

final class PressPackages extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /press-packages [operationId: get.press-packages] */
    /**
     * Get a list of press packages, sorted by publication date.
     */
    public static function get(?\ElifeSDK\GetParams\PressPackages $params = null): \ElifeSDK\Responses\PressPackages\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\PressPackages::class)->get($params);
    }

    /** GET /press-packages/{id} [operationId: get.press-packages.by.id] */
    /**
     * Get a press package.
     */
    public static function getById(string $id): \ElifeSDK\Responses\PressPackages\ById\Get\PressPackagesByIdResponse
    {
        return self::client()->resource(\ElifeSDK\Resources\PressPackages::class)->getById($id);
    }
}

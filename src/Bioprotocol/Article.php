<?php

declare(strict_types=1);

namespace ElifeSDK\Bioprotocol;

final class Article extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /bioprotocol/article/{id} [operationId: get.bioprotocol.article.by.id] */
    /**
     * BioProtocol protocol data for a specific article
     */
    public static function getById(string $id): \ElifeSDK\Responses\Bioprotocol\Article\ById\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\Bioprotocol\Article::class)->getById($id);
    }
}

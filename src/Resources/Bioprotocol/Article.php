<?php

declare(strict_types=1);

namespace ElifeSDK\Resources\Bioprotocol;

final class Article extends \ElifeSDK\Client
{
    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/bioprotocol/article/{id}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\Bioprotocol\\Article\\ById\\Get',
        'responseMediaType' => 'application/vnd.elife.bioprotocol+json;version=1',
    ];

    /**
     * BioProtocol protocol data for a specific article
     */
    public function getById(string $id): \ElifeSDK\Responses\Bioprotocol\Article\ById\Get
    {
        /** @var \ElifeSDK\Responses\Bioprotocol\Article\ById\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class Search extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/search',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\Search\\Get',
        'responseMediaType' => 'application/vnd.elife.search+json;version=2',
        'querySerialization' => [
            'elifeAssessmentSignificance[]' => 'multi',
            'elifeAssessmentStrength[]' => 'multi',
            'subject[]' => 'multi',
            'type[]' => 'multi',
        ],
    ];

    /**
     * Search.
     */
    public function get(\ElifeSDK\GetParams\Search $params): \ElifeSDK\Responses\Search\Get
    {
        /** @var \ElifeSDK\Responses\Search\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class AnnualReports extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/annual-reports',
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
        'responseType' => '\\ElifeSDK\\Responses\\AnnualReports\\Get',
        'responseMediaType' => 'application/vnd.elife.annual-report-list+json;version=2',
    ];

    /**
     * Get a list of annual reports, sorted by year.
     */
    public function get(?\ElifeSDK\GetParams\AnnualReports $params = null): \ElifeSDK\Responses\AnnualReports\Get
    {
        /** @var \ElifeSDK\Responses\AnnualReports\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_YEAR = [
        'method' => 'GET',
        'path' => '/annual-reports/{year}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
            410 => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
            410 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\AnnualReports\\ByYear\\Get',
        'responseMediaType' => 'application/vnd.elife.annual-report+json;version=2',
        'validation' => [
            'year' => [
                'minimum' => 2012,
            ],
        ],
    ];

    /**
     * Get an annual report.
     */
    public function getByYear(int $year): \ElifeSDK\Responses\AnnualReports\ByYear\Get
    {
        /** @var \ElifeSDK\Responses\AnnualReports\ByYear\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_YEAR), path: ['year' => $year]);
        return $result;
    }
}

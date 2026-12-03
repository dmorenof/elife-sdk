<?php

declare(strict_types=1);

namespace ElifeSDK;

final class AnnualReports extends \ElifeSDK\ELifeSciencesAPISDK
{
    /** GET /annual-reports [operationId: get.annual-reports] */
    /**
     * Get a list of annual reports, sorted by year.
     */
    public static function get(?\ElifeSDK\GetParams\AnnualReports $params = null): \ElifeSDK\Responses\AnnualReports\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\AnnualReports::class)->get($params);
    }

    /** GET /annual-reports/{year} [operationId: get.annual-reports.by.year] */
    /**
     * Get an annual report.
     */
    public static function getByYear(int $year): \ElifeSDK\Responses\AnnualReports\ByYear\Get
    {
        return self::client()->resource(\ElifeSDK\Resources\AnnualReports::class)->getByYear($year);
    }
}

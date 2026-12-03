<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\ByMetric\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get\ByMetricPeriodsResponse> */
final class ByMetricPeriodsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get\ByMetricPeriodsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

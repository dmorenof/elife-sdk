<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\Citations\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Metrics\ByType\ById\Citations\Get\ByIdCitationsResponse> */
final class ByIdCitationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Metrics\ByType\ById\Citations\Get\ByIdCitationsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

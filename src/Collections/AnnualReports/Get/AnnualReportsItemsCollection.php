<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\AnnualReports\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\AnnualReport> */
final class AnnualReportsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AnnualReport::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

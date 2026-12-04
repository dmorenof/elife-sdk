<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\AnnualReports\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\AnnualReport> */
final class AnnualReportsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AnnualReport::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Search\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\NumberOfResultsWithEachSubject> */
final class SearchSubjectsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\NumberOfResultsWithEachSubject::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

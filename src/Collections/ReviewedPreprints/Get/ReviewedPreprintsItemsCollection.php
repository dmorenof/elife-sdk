<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\ReviewedPreprints\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\ReviewedPreprint\Snippet8> */
final class ReviewedPreprintsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\ReviewedPreprint\Snippet8::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

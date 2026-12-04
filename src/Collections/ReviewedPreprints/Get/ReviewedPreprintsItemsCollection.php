<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\ReviewedPreprints\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\ReviewedPreprint\Snippet8> */
final class ReviewedPreprintsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\ReviewedPreprint\Snippet8::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

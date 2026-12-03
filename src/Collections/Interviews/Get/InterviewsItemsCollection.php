<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Interviews\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Interview\Snippet9> */
final class InterviewsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Interview\Snippet9::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

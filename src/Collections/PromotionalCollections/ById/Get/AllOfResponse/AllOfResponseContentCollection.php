<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollections\ById\Get\AllOfResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\OneOfContent64> */
final class AllOfResponseContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfContent64::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

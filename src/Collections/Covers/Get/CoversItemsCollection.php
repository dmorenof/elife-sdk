<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Covers\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Covers\Get\CoversItemsResponse> */
final class CoversItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Covers\Get\CoversItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

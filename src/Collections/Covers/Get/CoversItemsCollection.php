<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Covers\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\Covers\Get\CoversItemsResponse> */
final class CoversItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Covers\Get\CoversItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

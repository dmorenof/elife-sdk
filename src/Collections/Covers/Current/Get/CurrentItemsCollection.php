<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Covers\Current\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\Covers\Current\Get\CurrentItemsResponse> */
final class CurrentItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Covers\Current\Get\CurrentItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

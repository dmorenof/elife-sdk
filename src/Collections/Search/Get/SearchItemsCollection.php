<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Search\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\Search\Get\SearchItemsResponse> */
final class SearchItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Search\Get\SearchItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

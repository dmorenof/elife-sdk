<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Search\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Search\Get\SearchItemsResponse> */
final class SearchItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Search\Get\SearchItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

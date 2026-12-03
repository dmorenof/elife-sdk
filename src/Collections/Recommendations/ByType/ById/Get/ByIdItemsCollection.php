<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Recommendations\ByType\ById\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Recommendations\ByType\ById\Get\ByIdItemsResponse> */
final class ByIdItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Recommendations\ByType\ById\Get\ByIdItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

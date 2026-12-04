<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Community\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\Community\Get\CommunityItemsResponse> */
final class CommunityItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Community\Get\CommunityItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

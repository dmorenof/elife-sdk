<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Articles\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\Articles\Get\ArticlesItemsResponse> */
final class ArticlesItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Articles\Get\ArticlesItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collections\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Collection\Snippet> */
final class CollectionsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Collection\Snippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

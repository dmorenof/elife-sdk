<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollections\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\PromotionalCollectionSnippet> */
final class PromotionalCollectionsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PromotionalCollectionSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

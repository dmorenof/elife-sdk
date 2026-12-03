<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollections\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\PromotionalCollectionSnippet> */
final class PromotionalCollectionsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PromotionalCollectionSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

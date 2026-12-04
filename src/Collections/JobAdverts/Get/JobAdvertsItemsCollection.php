<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\JobAdverts\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\JobAdvertSnippet> */
final class JobAdvertsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\JobAdvertSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

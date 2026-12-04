<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Digests\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Digest\Snippet3> */
final class DigestsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Digest\Snippet3::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

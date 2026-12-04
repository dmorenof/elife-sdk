<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\LabsPosts\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\LabsPost\Snippet7> */
final class LabsPostsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\LabsPost\Snippet7::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

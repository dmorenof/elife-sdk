<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\LabsPosts\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\LabsPost\Snippet7> */
final class LabsPostsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\LabsPost\Snippet7::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

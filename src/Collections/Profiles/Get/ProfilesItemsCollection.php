<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Profiles\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\ProfileSnippet> */
final class ProfilesItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\ProfileSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

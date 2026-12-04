<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\PressPackageSnippet5> */
final class PressPackagesItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PressPackageSnippet5::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

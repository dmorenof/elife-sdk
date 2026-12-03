<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\PressPackageSnippet5> */
final class PressPackagesItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PressPackageSnippet5::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

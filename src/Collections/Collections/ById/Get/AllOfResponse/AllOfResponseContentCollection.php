<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collections\ById\Get\AllOfResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\OneOfContent18> */
final class AllOfResponseContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfContent18::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

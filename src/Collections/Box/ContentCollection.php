<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Box;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\OneOfContent2> */
final class ContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfContent2::class;
}

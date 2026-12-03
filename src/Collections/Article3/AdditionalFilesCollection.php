<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Article3;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Asset\File> */
final class AdditionalFilesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Asset\File::class;
}

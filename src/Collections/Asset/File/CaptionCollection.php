<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Asset\File;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Asset\File\CaptionDTO> */
final class CaptionCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Asset\File\CaptionDTO::class;
}

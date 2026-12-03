<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Has\Caption;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Has\Caption\CaptionDTO> */
final class CaptionCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Has\Caption\CaptionDTO::class;
}

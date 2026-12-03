<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Table;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Table\CaptionDTO> */
final class CaptionCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Table\CaptionDTO::class;
}

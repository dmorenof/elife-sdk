<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Figure;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Figure\AssetsDTO> */
final class AssetsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Figure\AssetsDTO::class;
}

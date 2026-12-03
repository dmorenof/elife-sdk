<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding2;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Funding2\AwardsDTO> */
final class AwardsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding2\AwardsDTO::class;
}

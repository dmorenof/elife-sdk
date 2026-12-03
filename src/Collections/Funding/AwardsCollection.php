<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Funding\AwardsDTO> */
final class AwardsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding\AwardsDTO::class;
}

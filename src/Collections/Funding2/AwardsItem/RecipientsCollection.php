<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding2\AwardsItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Funding2\AwardsItem\RecipientsDTO> */
final class RecipientsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding2\AwardsItem\RecipientsDTO::class;
}

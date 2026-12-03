<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding\AwardsItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Funding\AwardsItem\RecipientsDTO> */
final class RecipientsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding\AwardsItem\RecipientsDTO::class;
}

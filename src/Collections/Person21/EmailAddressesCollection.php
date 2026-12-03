<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Person21;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Person21\EmailAddressesDTO> */
final class EmailAddressesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Person21\EmailAddressesDTO::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\List3;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\List3\ItemsDTO> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\List3\ItemsDTO::class;
}

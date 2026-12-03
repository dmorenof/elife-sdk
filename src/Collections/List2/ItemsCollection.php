<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\List2;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\List2\ItemsDTO> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\List2\ItemsDTO::class;
}

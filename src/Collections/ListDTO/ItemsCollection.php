<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\ListDTO;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\ListDTO\ItemsDTO> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\ListDTO\ItemsDTO::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\AbstractDTO;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\AbstractDTO\ContentDTO> */
final class ContentCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AbstractDTO\ContentDTO::class;
}

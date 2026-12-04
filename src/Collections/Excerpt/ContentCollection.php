<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Excerpt\ContentDTO> */
final class ContentCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt\ContentDTO::class;
}

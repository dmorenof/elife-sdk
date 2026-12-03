<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Excerpt\ContentDTO> */
final class ContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt\ContentDTO::class;
}

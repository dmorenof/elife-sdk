<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt3;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Excerpt3\ContentDTO> */
final class ContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt3\ContentDTO::class;
}

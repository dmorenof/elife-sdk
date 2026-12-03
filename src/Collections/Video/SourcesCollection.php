<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Video;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Video\SourcesDTO> */
final class SourcesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Video\SourcesDTO::class;
}

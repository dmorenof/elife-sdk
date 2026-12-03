<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\AbstractDTO;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\AbstractDTO\ContentDTO> */
final class ContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AbstractDTO\ContentDTO::class;
}

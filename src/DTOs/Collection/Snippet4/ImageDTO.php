<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Collection\Snippet4;

final class ImageDTO extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Subject;

final class ImageDTO extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'banner',
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage3 $banner;
    public \ElifeSDK\DTOs\IIIFImage3 $thumbnail;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Subjects\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'banner',
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage3 $banner;
    public \ElifeSDK\DTOs\IIIFImage3 $thumbnail;
}

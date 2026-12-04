<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1;

final class AllOfContentVariant3ResponseVariant1ImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

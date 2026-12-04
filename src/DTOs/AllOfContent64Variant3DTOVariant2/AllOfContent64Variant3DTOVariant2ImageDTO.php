<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant2;

final class AllOfContent64Variant3DTOVariant2ImageDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

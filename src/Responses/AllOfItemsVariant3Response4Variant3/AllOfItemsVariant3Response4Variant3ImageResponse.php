<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant3Response4Variant3;

final class AllOfItemsVariant3Response4Variant3ImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

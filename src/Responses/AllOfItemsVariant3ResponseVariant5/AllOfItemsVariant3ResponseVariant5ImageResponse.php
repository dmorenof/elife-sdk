<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant3ResponseVariant5;

final class AllOfItemsVariant3ResponseVariant5ImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

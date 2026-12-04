<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant2ResponseVariant1;

final class AllOfItemsVariant2ResponseVariant1ImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

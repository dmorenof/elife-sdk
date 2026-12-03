<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant3Response2Variant5;

final class AllOfItemsVariant3Response2Variant5ImageResponse extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

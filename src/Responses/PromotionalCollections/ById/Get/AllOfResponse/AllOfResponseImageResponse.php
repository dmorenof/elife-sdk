<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PromotionalCollections\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
        'banner',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
    public \ElifeSDK\DTOs\IIIFImage $banner;
    public \ElifeSDK\DTOs\IIIFImage $social;
}

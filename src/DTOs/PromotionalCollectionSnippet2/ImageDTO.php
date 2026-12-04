<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionSnippet2;

final class ImageDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

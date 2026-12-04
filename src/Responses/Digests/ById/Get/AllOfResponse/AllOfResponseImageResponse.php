<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Digests\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

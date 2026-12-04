<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'social',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'social',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\LabsPosts\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
    public \ElifeSDK\DTOs\IIIFImage $social;
}

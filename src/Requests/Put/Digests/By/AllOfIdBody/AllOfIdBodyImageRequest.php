<?php

declare(strict_types=1);

namespace ElifeSDK\Requests\Put\Digests\By\AllOfIdBody;

final class AllOfIdBodyImageRequest extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

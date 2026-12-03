<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\ReviewedPreprint\Snippet2;

final class ImageDTO extends \Dmorenof\SdkRuntime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

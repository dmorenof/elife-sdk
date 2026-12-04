<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Article\Snippet2;

final class ImageDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage3 $social;
    public \ElifeSDK\DTOs\IIIFImage3 $thumbnail;
}

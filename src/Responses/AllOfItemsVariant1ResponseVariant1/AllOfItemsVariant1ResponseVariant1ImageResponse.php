<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant1ResponseVariant1;

final class AllOfItemsVariant1ResponseVariant1ImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

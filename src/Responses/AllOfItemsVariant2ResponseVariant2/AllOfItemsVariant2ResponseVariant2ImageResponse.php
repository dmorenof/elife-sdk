<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant2ResponseVariant2;

final class AllOfItemsVariant2ResponseVariant2ImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

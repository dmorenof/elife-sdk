<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant3Response5Variant1;

final class AllOfItemsVariant3Response5Variant1ImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

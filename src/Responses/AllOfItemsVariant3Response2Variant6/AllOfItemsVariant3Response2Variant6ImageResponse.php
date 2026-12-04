<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfItemsVariant3Response2Variant6;

final class AllOfItemsVariant3Response2Variant6ImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

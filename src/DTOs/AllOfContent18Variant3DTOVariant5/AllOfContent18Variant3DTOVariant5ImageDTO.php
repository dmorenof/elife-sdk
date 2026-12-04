<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfContent18Variant3DTOVariant5;

final class AllOfContent18Variant3DTOVariant5ImageDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

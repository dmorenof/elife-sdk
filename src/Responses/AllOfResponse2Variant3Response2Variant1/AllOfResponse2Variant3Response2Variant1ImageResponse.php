<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3Response2Variant1;

final class AllOfResponse2Variant3Response2Variant1ImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage $social;
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

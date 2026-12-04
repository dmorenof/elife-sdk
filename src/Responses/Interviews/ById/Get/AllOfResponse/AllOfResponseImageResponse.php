<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Interviews\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
    public \ElifeSDK\DTOs\IIIFImage $social;
}

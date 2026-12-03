<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Interviews\ById\Get\AllOfResponse;

final class AllOfResponseImageResponse extends \Dmorenof\SdkRuntime\DTO
{
    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
    public \ElifeSDK\DTOs\IIIFImage $social;
}

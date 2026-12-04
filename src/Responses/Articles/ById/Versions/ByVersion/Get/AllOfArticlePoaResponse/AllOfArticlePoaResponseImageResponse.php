<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticlePoaResponse;

final class AllOfArticlePoaResponseImageResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
    ];

    public \ElifeSDK\DTOs\IIIFImage3 $social;
    public \ElifeSDK\DTOs\IIIFImage3 $thumbnail;
}

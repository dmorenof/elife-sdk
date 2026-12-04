<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse\RelatedContentResponse> */
final class RelatedContentCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse\RelatedContentResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse\RelatedContentResponse> */
final class RelatedContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse\RelatedContentResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

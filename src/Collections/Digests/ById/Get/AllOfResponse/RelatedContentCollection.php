<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Digests\ById\Get\AllOfResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Digests\ById\Get\AllOfResponse\RelatedContentResponse> */
final class RelatedContentCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Digests\ById\Get\AllOfResponse\RelatedContentResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

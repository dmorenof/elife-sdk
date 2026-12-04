<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Put\Digests\By\AllOfIdBody;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\Requests\Put\Digests\By\AllOfIdBody\RelatedContentRequest> */
final class RelatedContentCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Requests\Put\Digests\By\AllOfIdBody\RelatedContentRequest::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

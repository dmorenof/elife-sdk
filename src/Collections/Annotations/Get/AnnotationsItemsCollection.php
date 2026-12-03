<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Annotations\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Annotations\Get\AnnotationsItemsResponse> */
final class AnnotationsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Annotations\Get\AnnotationsItemsResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
        'jsonSchema' => '{"items":{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}}',
    ];
    protected const array ITEM_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}',
    ];
}

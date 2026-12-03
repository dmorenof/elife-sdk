<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Events\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Event\Snippet6> */
final class EventsItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Event\Snippet6::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

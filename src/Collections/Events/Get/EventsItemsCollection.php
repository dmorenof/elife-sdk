<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Events\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Event\Snippet6> */
final class EventsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Event\Snippet6::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

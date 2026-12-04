<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\People\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Person21> */
final class PeopleItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Person21::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

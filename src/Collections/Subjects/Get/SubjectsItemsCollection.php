<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Subjects\Get;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\Subject> */
final class SubjectsItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Subject::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

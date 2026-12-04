<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Article\Snippet;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\SubjectSnippet> */
final class SubjectsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\SubjectSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

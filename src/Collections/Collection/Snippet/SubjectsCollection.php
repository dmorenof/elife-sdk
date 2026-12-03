<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collection\Snippet;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\SubjectSnippet> */
final class SubjectsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\SubjectSnippet::class;
}

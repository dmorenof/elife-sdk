<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Article;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Reviewer> */
final class ReviewersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Reviewer::class;
}

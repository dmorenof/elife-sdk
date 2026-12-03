<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Person21;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\Place> */
final class AffiliationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Place::class;
}

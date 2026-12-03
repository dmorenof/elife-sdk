<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Address;

/** @extends \Dmorenof\SdkRuntime\TypedArray<string> */
final class FormattedCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'minLength' => 1,
    ];
}

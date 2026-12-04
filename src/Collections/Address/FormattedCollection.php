<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Address;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class FormattedCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'minLength' => 1,
    ];
}

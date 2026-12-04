<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\AllOfMediaContactsItem;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class PhoneNumbersCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'pattern' => '^\\+[0-9]{8,15}(;ext=[0-9]+)?$',
    ];
}

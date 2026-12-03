<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\AllOfMediaContactsItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<string> */
final class PhoneNumbersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'pattern' => '^\\+[0-9]{8,15}(;ext=[0-9]+)?$',
    ];
}

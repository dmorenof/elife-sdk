<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\CaptionDTOVariant3;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class CaptionDTOVariant3TablesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'pattern' => '^<table>[\\s\\S]+</table>$',
    ];
}

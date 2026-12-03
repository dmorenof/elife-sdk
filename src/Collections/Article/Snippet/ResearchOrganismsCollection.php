<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Article\Snippet;

/** @extends \Dmorenof\SdkRuntime\TypedArray<string> */
final class ResearchOrganismsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
    protected const array ITEM_VALIDATION = [
        'minLength' => 1,
    ];
}

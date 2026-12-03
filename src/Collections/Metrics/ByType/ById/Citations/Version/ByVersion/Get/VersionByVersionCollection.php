<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionResponse> */
final class VersionByVersionCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

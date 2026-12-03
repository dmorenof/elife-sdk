<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseBodyResponse> */
final class AllOfArticleVorResponseBodyCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseBodyResponse::class;
    protected const array COLLECTION_VALIDATION = [
        'jsonSchema' => '{"items":{"required":["id"]}}',
    ];
    protected const array ITEM_VALIDATION = [
        'jsonSchema' => '{"required":["id"]}',
    ];
}

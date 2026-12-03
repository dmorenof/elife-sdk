<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\BlogArticles\Get;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\BlogArticleSnippet> */
final class BlogArticlesItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\BlogArticleSnippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

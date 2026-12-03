<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collections\ById\Get\AllOfResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\ElifeSDK\DTOs\PodcastEpisode\Snippet> */
final class PodcastEpisodesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PodcastEpisode\Snippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

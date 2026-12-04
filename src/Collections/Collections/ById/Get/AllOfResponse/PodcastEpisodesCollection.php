<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collections\ById\Get\AllOfResponse;

/** @extends \SDKGenerator\Runtime\TypedArray<\ElifeSDK\DTOs\PodcastEpisode\Snippet> */
final class PodcastEpisodesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PodcastEpisode\Snippet::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}

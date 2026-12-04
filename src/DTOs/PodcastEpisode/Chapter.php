<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisode;

/**
 * Podcast episode chapter
 */
final class Chapter extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'chapter',
        'episode',
        'type',
    ];

    public \ElifeSDK\DTOs\PodcastEpisode\Chapter2 $chapter;
    public \ElifeSDK\DTOs\PodcastEpisode\Snippet3 $episode;
    public \ElifeSDK\Enums\PodcastEpisode\Chapter\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'chapter' => $value instanceof \stdClass ? $this->chapter = new \ElifeSDK\DTOs\PodcastEpisode\Chapter2($value) : parent::assignMember($name, $value),
            'episode' => $value instanceof \stdClass ? $this->episode = new \ElifeSDK\DTOs\PodcastEpisode\Snippet3($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\PodcastEpisode\Chapter\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get;

/**
 * Podcast episode
 */
final class PodcastEpisodesByNumberResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'chapters',
        'image',
        'number',
        'published',
        'sources',
        'title',
    ];

    protected const array VALIDATION = [
        'chapters' => [
            'minItems' => 1,
        ],
        'number' => [
            'minimum' => 1,
        ],
        'sources' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\PodcastEpisodes\ByNumber\Get\AllOfResponse\AllOfResponseChaptersCollection $chapters {
        set {
            $this->assigning('chapters', $value);
            $this->chapters = $value;
        }
    }
    public \ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get\AllOfResponse\AllOfResponseImageResponse $image;
    /**
     * Description of the episode
     */
    public string $impactStatement;
    /**
     * Number
     */
    public int $number {
        set {
            $this->assigning('number', $value);
            $this->number = $value;
        }
    }
    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Collections\PodcastEpisodes\ByNumber\Get\AllOfResponse\AllOfResponseSourcesCollection $sources {
        set {
            $this->assigning('sources', $value);
            $this->sources = $value;
        }
    }
    /**
     * Title
     */
    public string $title;
    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $updated;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'number' => is_int($value) ? $this->number = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

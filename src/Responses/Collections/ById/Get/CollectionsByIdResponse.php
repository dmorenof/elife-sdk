<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Collections\ById\Get;

/**
 * Collection
 */
final class CollectionsByIdResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'curators',
        'id',
        'image',
        'published',
        'selectedCurator',
        'title',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'curators' => [
            'minItems' => 1,
        ],
        'podcastEpisodes' => [
            'uniqueItems' => true,
        ],
        'relatedContent' => [
            'uniqueItems' => true,
        ],
    ];

    public \ElifeSDK\Collections\Collections\ById\Get\AllOfResponse\AllOfResponseContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    /**
     * List of curators, ordered by name
     */
    public \ElifeSDK\Collections\Collections\ById\Get\AllOfResponse\AllOfResponseCuratorsCollection $curators {
        set {
            $this->assigning('curators', $value);
            $this->curators = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Responses\Collections\ById\Get\AllOfResponse\AllOfResponseImageResponse $image;
    /**
     * Description of the collection
     */
    public string $impactStatement;
    public \ElifeSDK\Collections\Collections\ById\Get\AllOfResponse\PodcastEpisodesCollection $podcastEpisodes {
        set {
            $this->assigning('podcastEpisodes', $value);
            $this->podcastEpisodes = $value;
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
    public \ElifeSDK\Collections\Collections\ById\Get\AllOfResponse\AllOfResponseContentCollection $relatedContent {
        set {
            $this->assigning('relatedContent', $value);
            $this->relatedContent = $value;
        }
    }
    public \ElifeSDK\Responses\Collections\ById\Get\AllOfResponse\SelectedCuratorResponse $selectedCurator;
    /**
     * Collection subjects
     */
    public \ElifeSDK\Collections\Collection\Snippet\SubjectsCollection $subjects;
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $summary;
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
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'podcastEpisodes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->podcastEpisodes = new \ElifeSDK\Collections\Collections\ById\Get\AllOfResponse\PodcastEpisodesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\PodcastEpisode\Snippet::class)) : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Collection\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'summary' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->summary = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

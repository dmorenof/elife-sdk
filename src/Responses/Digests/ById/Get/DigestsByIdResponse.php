<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Digests\ById\Get;

/**
 * Digest
 */
final class DigestsByIdResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'id',
        'image',
        'relatedContent',
        'stage',
        'title',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
        'relatedContent' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * Content
     */
    public \ElifeSDK\Collections\Section10\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Responses\Digests\ById\Get\AllOfResponse\AllOfResponseImageResponse $image;
    /**
     * Description of the digest
     */
    public string $impactStatement;
    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Collections\Digests\ById\Get\AllOfResponse\RelatedContentCollection $relatedContent {
        set {
            $this->assigning('relatedContent', $value);
            $this->relatedContent = $value;
        }
    }
    public \ElifeSDK\Enums\Digests\ById\Get\AllOfResponse\AllOfResponseStageEnum $stage;
    /**
     * Digest subjects
     */
    public \ElifeSDK\Collections\Article\Snippet\SubjectsCollection $subjects {
        set {
            $this->assigning('subjects', $value);
            $this->subjects = $value;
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
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'stage' => is_string($value) ? $this->stage = \ElifeSDK\Enums\Digests\ById\Get\AllOfResponse\AllOfResponseStageEnum::from($value) : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

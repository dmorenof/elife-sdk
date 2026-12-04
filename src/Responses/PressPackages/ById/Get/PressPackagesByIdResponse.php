<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PressPackages\ById\Get;

/**
 * Press package
 */
final class PressPackagesByIdResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'id',
        'published',
        'title',
    ];

    protected const array VALIDATION = [
        'about' => [
            'minItems' => 1,
        ],
        'content' => [
            'minItems' => 1,
        ],
        'relatedContent' => [
            'uniqueItems' => true,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * Descriptions of the publications referenced in the press package
     */
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $about {
        set {
            $this->assigning('about', $value);
            $this->about = $value;
        }
    }
    /**
     * Content
     */
    public \ElifeSDK\Collections\Article\VoRSnippet\ElifeAssessment\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse\AllOfResponseImageResponse $image;
    /**
     * Description of the press package
     */
    public string $impactStatement;
    public \ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\MediaContactsCollection $mediaContacts;
    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\RelatedContentCollection $relatedContent {
        set {
            $this->assigning('relatedContent', $value);
            $this->relatedContent = $value;
        }
    }
    /**
     * Press package subjects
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
            'about' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->about = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

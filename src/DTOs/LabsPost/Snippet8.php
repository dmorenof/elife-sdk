<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\LabsPost;

/**
 * Labs post snippet
 */
final class Snippet8 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'published',
        'title',
    ];

    protected const array VALIDATION = [
        'id' => [
            'pattern' => '^[a-z0-9-]+$',
        ],
    ];

    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \ElifeSDK\DTOs\LabsPost\Snippet8\ImageDTO $image;
    /**
     * Description of the post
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
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

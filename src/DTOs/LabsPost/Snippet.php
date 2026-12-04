<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\LabsPost;

/**
 * Labs post snippet
 */
final class Snippet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'published',
        'title',
    ];

    public string $id;
    public \ElifeSDK\DTOs\LabsPost\Snippet\ImageDTO $image;
    /**
     * Description of the post
     */
    public string $impactStatement;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    /**
     * Title
     */
    public string $title;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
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

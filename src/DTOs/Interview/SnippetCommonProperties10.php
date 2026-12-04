<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Interview;

/**
 * Interview snippet common properties
 */
final class SnippetCommonProperties10 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'interviewee',
        'published',
        'title',
    ];

    protected const array VALIDATION = [
        'id' => [
            'pattern' => '^[a-z0-9-]+$',
        ],
        'impactStatement' => [
            'minLength' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \ElifeSDK\DTOs\Interview\SnippetCommonProperties10\ImageDTO $image;
    public string $impactStatement {
        set {
            $this->assigning('impactStatement', $value);
            $this->impactStatement = $value;
        }
    }
    public \ElifeSDK\DTOs\Person $interviewee;
    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $published;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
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
    public string $updated;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'interviewee' => $value instanceof \stdClass ? $this->interviewee = new \ElifeSDK\DTOs\Person($value) : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

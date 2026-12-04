<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Event;

/**
 * Event snippet
 */
final class Snippet6 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ends',
        'id',
        'published',
        'starts',
        'title',
    ];

    protected const array VALIDATION = [
        'id' => [
            'pattern' => '^[a-z0-9-]+$',
        ],
        'timezone' => [
            'pattern' => '^[A-Za-z]+(/[A-Za-z_-]+)+$',
        ],
    ];

    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $ends;
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    /**
     * Description of the article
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
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $starts;
    /**
     * Timezone (from the IANA time zone database) for non-online events
     */
    public string $timezone {
        set {
            $this->assigning('timezone', $value);
            $this->timezone = $value;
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
    /**
     * URI if the event details are held elsewhere
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ends' => is_string($value) ? $this->ends = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'starts' => is_string($value) ? $this->starts = $value : parent::assignMember($name, $value),
            'timezone' => is_string($value) ? $this->timezone = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

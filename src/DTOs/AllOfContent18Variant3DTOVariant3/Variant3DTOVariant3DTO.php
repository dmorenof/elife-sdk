<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfContent18Variant3DTOVariant3;

final class Variant3DTOVariant3DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ends',
        'id',
        'published',
        'starts',
        'title',
    ];

    protected const array VALIDATION = [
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
    public string $id;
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
    public \ElifeSDK\Enums\AllOfContent18Variant3DTOVariant3\AllOfContent18Variant3DTOVariant3TypeEnum $type;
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
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfContent18Variant3DTOVariant3\AllOfContent18Variant3DTOVariant3TypeEnum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

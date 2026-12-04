<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Variant3Variant7Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'image',
        'number',
        'published',
        'sources',
        'title',
    ];

    protected const array VALIDATION = [
        'number' => [
            'minimum' => 1,
        ],
        'sources' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant7\AllOfResponse2Variant3ResponseVariant7ImageResponse $image;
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
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Collections\AllOfResponse2Variant3ResponseVariant7\AllOfResponse2Variant3ResponseVariant7SourcesCollection $sources {
        set {
            $this->assigning('sources', $value);
            $this->sources = $value;
        }
    }
    /**
     * Title
     */
    public string $title;
    public \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant7\AllOfResponse2Variant3ResponseVariant7TypeEnum $type;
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
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'number' => is_int($value) ? $this->number = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant7\AllOfResponse2Variant3ResponseVariant7TypeEnum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

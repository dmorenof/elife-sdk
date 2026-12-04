<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant6;

final class Variant3Variant6Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'published',
        'title',
    ];

    public string $id;
    public \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant6\AllOfResponse2Variant3ResponseVariant6ImageResponse $image;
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
    public \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant6\AllOfResponse2Variant3ResponseVariant6TypeEnum $type;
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
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant6\AllOfResponse2Variant3ResponseVariant6TypeEnum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

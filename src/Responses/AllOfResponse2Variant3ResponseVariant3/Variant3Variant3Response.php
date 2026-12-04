<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant3;

final class Variant3Variant3Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'stage',
        'title',
    ];

    protected const array VALIDATION = [
        'subjects' => [
            'uniqueItems' => true,
        ],
    ];

    public string $id;
    public \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant3\AllOfResponse2Variant3ResponseVariant3ImageResponse $image;
    /**
     * Description of the digest
     */
    public string $impactStatement;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant3\AllOfResponse2Variant3ResponseVariant3StageEnum $stage;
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
    public \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant3\AllOfResponse2Variant3ResponseVariant3TypeEnum $type;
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
            'stage' => is_string($value) ? $this->stage = \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant3\AllOfResponse2Variant3ResponseVariant3StageEnum::from($value) : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfResponse2Variant3ResponseVariant3\AllOfResponse2Variant3ResponseVariant3TypeEnum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1;

final class Variant3Variant1Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'published',
        'selectedCurator',
        'title',
    ];

    public string $id;
    public \ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1\AllOfContentVariant3ResponseVariant1ImageResponse $image;
    /**
     * Description of the collection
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
    public \ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1\SelectedCuratorResponse $selectedCurator;
    /**
     * Collection subjects
     */
    public \ElifeSDK\Collections\Collection\Snippet\SubjectsCollection $subjects;
    /**
     * Title
     */
    public string $title;
    public \ElifeSDK\Enums\AllOfContentVariant3ResponseVariant1\AllOfContentVariant3ResponseVariant1TypeEnum $type;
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
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Collection\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfContentVariant3ResponseVariant1\AllOfContentVariant3ResponseVariant1TypeEnum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

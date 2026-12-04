<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Subject
 */
final class Subject extends \ElifeSDK\DTOs\SubjectSnippet44
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'impactStatement',
        'name',
    ];

    protected const array VALIDATION = [
        'id' => [
            'pattern' => '^[a-z0-9-]+$',
        ],
        'name' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $aimsAndScope;
    public \ElifeSDK\DTOs\Subject\ImageDTO $image;
    /**
     * Description of the subject
     */
    public string $impactStatement;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'aimsAndScope' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->aimsAndScope = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

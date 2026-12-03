<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Person snippet
 */
final class PersonSnippet extends \ElifeSDK\DTOs\Person
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
        'type',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public string $id;
    public \ElifeSDK\DTOs\IIIFImage3 $image;
    public \ElifeSDK\DTOs\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \ElifeSDK\DTOs\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

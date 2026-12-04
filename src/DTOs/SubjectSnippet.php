<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Subject snippet
 */
class SubjectSnippet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 1,
        ],
    ];

    public string $id;
    /**
     * Name
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

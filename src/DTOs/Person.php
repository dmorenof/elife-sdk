<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Person
 */
class Person extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public \ElifeSDK\DTOs\Name $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => $value instanceof \stdClass ? $this->name = new \ElifeSDK\DTOs\Name($value) : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

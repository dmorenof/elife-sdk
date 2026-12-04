<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Reviewer
 */
final class Reviewer extends \ElifeSDK\DTOs\Person
{
    public const array REQUIRED_FIELDS = [
        'name',
        'role',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
        'role' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Person21\AffiliationsCollection $affiliations;
    public string $role {
        set {
            $this->assigning('role', $value);
            $this->role = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'affiliations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->affiliations = new \ElifeSDK\Collections\Person21\AffiliationsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Place::class)) : parent::assignMember($name, $value),
            'role' => is_string($value) ? $this->role = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

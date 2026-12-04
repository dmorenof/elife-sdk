<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Funding
 */
final class Funding2 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'statement',
    ];

    protected const array VALIDATION = [
        'statement' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Funding2\AwardsCollection $awards;
    public string $statement {
        set {
            $this->assigning('statement', $value);
            $this->statement = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'statement' => is_string($value) ? $this->statement = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

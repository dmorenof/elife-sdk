<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Name
 */
final class Name extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'index',
        'preferred',
    ];

    protected const array VALIDATION = [
        'preferred' => [
            'minLength' => 1,
        ],
    ];

    /**
     * This is the name that should be used for indexing people.
     *
     * For example:
     *   - Schekman, Randy
     *   - VijayRaghavan, Krishnaswamy
     *   - Li Wenhui
     *
     */
    public mixed $index;
    /**
     * This is generally the name that is used by the person for English-language publications.
     *
     * For example:
     *   - Randy Schekman
     *   - K. VijayRaghavan
     *   - Li Wenhui
     *
     */
    public string $preferred {
        set {
            $this->assigning('preferred', $value);
            $this->preferred = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preferred' => is_string($value) ? $this->preferred = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

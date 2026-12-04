<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Figure
 */
final class Figure11 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'assets',
        'type',
    ];

    protected const array VALIDATION = [
        'assets' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Figure11\AssetsCollection $assets {
        set {
            $this->assigning('assets', $value);
            $this->assets = $value;
        }
    }
    public \ElifeSDK\Enums\Figure11\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Figure11\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

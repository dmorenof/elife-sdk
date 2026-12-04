<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Type
 */
final class Type extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'label',
    ];

    protected const array VALIDATION = [
        'label' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Enums\Type\IdEnum $id;
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = \ElifeSDK\Enums\Type\IdEnum::from($value) : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

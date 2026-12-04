<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Person21;

final class EmailAddressesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'access',
        'value',
    ];

    public \ElifeSDK\Enums\Person21\EmailAddressesItem\AccessEnum $access;
    /**
     * Format: email
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'access' => is_string($value) ? $this->access = \ElifeSDK\Enums\Person21\EmailAddressesItem\AccessEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

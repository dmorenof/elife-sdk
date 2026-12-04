<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\People\ById\Get\AllOfResponse;

final class EmailAddressesResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'access',
        'value',
    ];

    public \ElifeSDK\Enums\People\ById\Get\AllOfResponse\EmailAddressesItem\EmailAddressesItemAccessEnum $access;
    /**
     * Format: email
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'access' => is_string($value) ? $this->access = \ElifeSDK\Enums\People\ById\Get\AllOfResponse\EmailAddressesItem\EmailAddressesItemAccessEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

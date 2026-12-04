<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Profiles\ById\Get\AllOfResponse;

final class AllOfResponseAffiliationsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'access',
        'value',
    ];

    public \ElifeSDK\Enums\AccessLevel $access;
    public \ElifeSDK\DTOs\Place $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'access' => is_string($value) ? $this->access = \ElifeSDK\Enums\AccessLevel::from($value) : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \ElifeSDK\DTOs\Place($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

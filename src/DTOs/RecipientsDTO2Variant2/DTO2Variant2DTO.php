<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\RecipientsDTO2Variant2;

final class DTO2Variant2DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'type',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 1,
        ],
    ];

    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    public \ElifeSDK\Enums\RecipientsDTO2Variant2\RecipientsDTO2Variant2TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\RecipientsDTO2Variant2\RecipientsDTO2Variant2TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding2\AwardsItem;

final class SourceDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\Address $address;
    public string $funderId;
    public \ElifeSDK\Collections\Address\FormattedCollection $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \ElifeSDK\DTOs\Address($value) : parent::assignMember($name, $value),
            'funderId' => is_string($value) ? $this->funderId = $value : parent::assignMember($name, $value),
            'name' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->name = new \ElifeSDK\Collections\Address\FormattedCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

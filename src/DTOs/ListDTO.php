<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * List
 */
final class ListDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
        'prefix',
        'type',
    ];

    protected const array VALIDATION = [
        'items' => [
            'minItems' => 1,
        ],
    ];

    /**
     * List items
     */
    public \ElifeSDK\Collections\ListDTO\ItemsCollection $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }
    public \ElifeSDK\Enums\ListDTO\PrefixEnum $prefix;
    public \ElifeSDK\Enums\ListDTO\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'prefix' => is_string($value) ? $this->prefix = \ElifeSDK\Enums\ListDTO\PrefixEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\ListDTO\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

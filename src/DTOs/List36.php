<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * List
 */
final class List36 extends \SDKGenerator\Runtime\DTO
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
    public \ElifeSDK\Collections\List36\ItemsCollection $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }
    public \ElifeSDK\Enums\List36\PrefixEnum $prefix;
    public \ElifeSDK\Enums\List36\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'prefix' => is_string($value) ? $this->prefix = \ElifeSDK\Enums\List36\PrefixEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\List36\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PromotionalCollections;

/**
 * Promotional collection list
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
        'total',
    ];

    protected const array VALIDATION = [
        'items' => [
            'uniqueItems' => true,
        ],
        'total' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\PromotionalCollections\Get\PromotionalCollectionsItemsCollection $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }
    public int $total {
        set {
            $this->assigning('total', $value);
            $this->total = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \ElifeSDK\Collections\PromotionalCollections\Get\PromotionalCollectionsItemsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\PromotionalCollectionSnippet::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

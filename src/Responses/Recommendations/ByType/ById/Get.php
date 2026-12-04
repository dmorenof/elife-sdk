<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Recommendations\ByType\ById;

/**
 * Recommendations list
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

    public \ElifeSDK\Collections\Recommendations\ByType\ById\Get\ByIdItemsCollection $items {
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
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

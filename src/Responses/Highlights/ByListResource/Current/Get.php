<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Highlights\ByListResource\Current;

/**
 * Highlight list
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
        'total',
    ];

    protected const array VALIDATION = [
        'total' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\Highlights\ByListResource\Current\Get\CurrentItemsCollection $items;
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

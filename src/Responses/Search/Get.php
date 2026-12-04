<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Search;

/**
 * Search results
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
        'subjects',
        'total',
        'types',
    ];

    protected const array VALIDATION = [
        'items' => [
            'uniqueItems' => true,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
        'total' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\Search\Get\SearchItemsCollection $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }
    public \ElifeSDK\Collections\Search\Get\SearchSubjectsCollection $subjects {
        set {
            $this->assigning('subjects', $value);
            $this->subjects = $value;
        }
    }
    public int $total {
        set {
            $this->assigning('total', $value);
            $this->total = $value;
        }
    }
    public \ElifeSDK\DTOs\ContentTypes2 $types;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            'types' => $value instanceof \stdClass ? $this->types = new \ElifeSDK\DTOs\ContentTypes2($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

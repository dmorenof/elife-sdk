<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Annotations;

/**
 * Annotation list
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
            'jsonSchema' => '{"items":{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}}',
        ],
        'total' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\Annotations\Get\AnnotationsItemsCollection $items {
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

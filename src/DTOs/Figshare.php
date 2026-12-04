<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Figshare
 */
final class Figshare extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'height',
        'id',
        'title',
        'type',
        'width',
    ];

    protected const array VALIDATION = [
        'height' => [
            'minimum' => 1,
        ],
        'width' => [
            'minimum' => 1,
        ],
    ];

    public int $height {
        set {
            $this->assigning('height', $value);
            $this->height = $value;
        }
    }
    public string $id;
    public string $title;
    public \ElifeSDK\Enums\Figshare\TypeEnum $type;
    public int $width {
        set {
            $this->assigning('width', $value);
            $this->width = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'height' => is_int($value) ? $this->height = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Figshare\TypeEnum::from($value) : parent::assignMember($name, $value),
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

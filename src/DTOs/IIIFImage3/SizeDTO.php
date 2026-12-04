<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\IIIFImage3;

final class SizeDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'height',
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
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

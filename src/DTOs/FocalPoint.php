<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Focal point
 *
 * Point on the image that is considered to be the focal point of the image.
 *
 * If not present, 50 can be used for both `x` and `y`.
 *
 */
final class FocalPoint extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'x',
        'y',
    ];

    protected const array VALIDATION = [
        'x' => [
            'minimum' => 0,
            'maximum' => 100,
        ],
        'y' => [
            'minimum' => 0,
            'maximum' => 100,
        ],
    ];

    /**
     * Percentage on the horizontal axis.
     *
     */
    public int $x {
        set {
            $this->assigning('x', $value);
            $this->x = $value;
        }
    }
    /**
     * Percentage on the vertical axis.
     *
     */
    public int $y {
        set {
            $this->assigning('y', $value);
            $this->y = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'x' => is_int($value) ? $this->x = $value : parent::assignMember($name, $value),
            'y' => is_int($value) ? $this->y = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

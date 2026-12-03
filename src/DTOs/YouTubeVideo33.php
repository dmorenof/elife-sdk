<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * YouTube video
 */
final class YouTubeVideo33 extends \ElifeSDK\DTOs\Has\Caption37
{
    public const array REQUIRED_FIELDS = [
        'height',
        'id',
        'type',
        'width',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'height' => [
            'minimum' => 1,
        ],
        'title' => [
            'minLength' => 1,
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
    public \ElifeSDK\Enums\YouTubeVideo33\TypeEnum $type;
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
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\YouTubeVideo33\TypeEnum::from($value) : parent::assignMember($name, $value),
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

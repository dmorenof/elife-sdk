<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Image
 */
final class Image33 extends \ElifeSDK\DTOs\Has\Caption37
{
    public const array REQUIRED_FIELDS = [
        'image',
        'type',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public string $id;
    public \ElifeSDK\DTOs\IIIFImage $image;
    public bool $inline;
    public \ElifeSDK\Enums\Image33\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'inline' => is_bool($value) ? $this->inline = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Image33\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

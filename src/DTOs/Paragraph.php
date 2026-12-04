<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Paragraph
 */
final class Paragraph extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
        'type',
    ];

    public string $text;
    public \ElifeSDK\Enums\Paragraph\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Paragraph\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Quote
 */
final class Quote33 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
        'type',
    ];

    protected const array VALIDATION = [
        'text' => [
            'minItems' => 1,
        ],
    ];

    public string $cite;
    public \ElifeSDK\Collections\Profile29\ContentCollection $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }
    public \ElifeSDK\Enums\Quote33\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cite' => is_string($value) ? $this->cite = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Quote33\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

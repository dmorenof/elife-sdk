<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Quote
 */
final class Quote extends \SDKGenerator\Runtime\DTO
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
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }
    public \ElifeSDK\Enums\Quote\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cite' => is_string($value) ? $this->cite = $value : parent::assignMember($name, $value),
            'text' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->text = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Quote\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

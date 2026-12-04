<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Excerpt
 */
final class Excerpt35 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'type',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
    ];

    public string $cite;
    /**
     * Content
     */
    public \ElifeSDK\Collections\Excerpt35\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public \ElifeSDK\Enums\Excerpt35\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cite' => is_string($value) ? $this->cite = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Excerpt35\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

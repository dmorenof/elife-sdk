<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Profile
 */
final class Profile29 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'image',
        'type',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Profile29\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public \ElifeSDK\DTOs\IIIFImage $image;
    public \ElifeSDK\Enums\Profile29\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Profile29\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

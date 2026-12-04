<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Google map
 */
final class GoogleMap extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'title',
        'type',
    ];

    public string $id;
    public string $title;
    public \ElifeSDK\Enums\GoogleMap\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\GoogleMap\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

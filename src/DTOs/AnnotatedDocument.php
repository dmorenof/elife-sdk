<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Annotated document
 */
final class AnnotatedDocument extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'title',
        'uri',
    ];

    /**
     * Document title when the annotation was created
     */
    public string $title;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

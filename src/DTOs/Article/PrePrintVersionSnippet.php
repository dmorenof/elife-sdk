<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Article;

/**
 * Article pre-print version snippet
 */
final class PrePrintVersionSnippet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'date',
        'description',
        'status',
        'uri',
    ];

    /**
     * eLife restriction over the ISO8601 standard
     *
     * For example:
     *     - 2016-09-16T12:34:56Z
     *
     * Format: date-time
     */
    public string $date;
    public string $description;
    public \ElifeSDK\Enums\Article\PrePrintVersionSnippet\StatusEnum $status;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \ElifeSDK\Enums\Article\PrePrintVersionSnippet\StatusEnum::from($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

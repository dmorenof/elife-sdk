<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions;

/**
 * Article history
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'versions',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"received":["accepted"],"accepted":["received"]}}',
    ];

    protected const array VALIDATION = [
        'versions' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Format: date
     */
    public string $accepted;
    /**
     * Format: date
     */
    public string $received;
    /**
     * Format: date
     */
    public string $sentForReview;
    /**
     * List of article versions, sorted by version in descending order
     */
    public \ElifeSDK\Collections\Articles\ById\Versions\Get\VersionsVersionsCollection $versions {
        set {
            $this->assigning('versions', $value);
            $this->versions = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accepted' => is_string($value) ? $this->accepted = $value : parent::assignMember($name, $value),
            'received' => is_string($value) ? $this->received = $value : parent::assignMember($name, $value),
            'sentForReview' => is_string($value) ? $this->sentForReview = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

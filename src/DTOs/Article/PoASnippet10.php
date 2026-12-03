<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Article;

/**
 * Article PoA snippet
 */
final class PoASnippet10 extends \ElifeSDK\DTOs\Article\Snippet14
{
    public const array REQUIRED_FIELDS = [
        'doi',
        'elocationId',
        'id',
        'stage',
        'title',
        'type',
        'version',
        'volume',
    ];

    protected const array VALIDATION = [
        'authorLine' => [
            'minLength' => 1,
        ],
        'elocationId' => [
            'minLength' => 1,
        ],
        'image' => [
            'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
        ],
        'researchOrganisms' => [
            'uniqueItems' => true,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
        'title' => [
            'minLength' => 1,
        ],
        'titlePrefix' => [
            'minLength' => 1,
        ],
        'version' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minimum' => 1,
        ],
    ];

    public \ElifeSDK\Enums\Article\PoASnippet10\StatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \ElifeSDK\Enums\Article\PoASnippet10\StatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

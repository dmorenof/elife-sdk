<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Response2Variant12Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'author',
        'date',
        'id',
        'publisher',
        'title',
        'type',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
    ];

    protected const array VALIDATION = [
        'discriminator' => [
            'pattern' => '^[a-z]+$',
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\Person $author;
    /**
     * A date, where the month and/or day may not be known/available.
     *
     * For example:
     *   - 2016
     *   - 2016-09
     *   - 2016-09-16
     *
     */
    public string $date;
    /**
     * If the first author of a reference has two or more references published in the same year in the same
     * list, this property will be a letter (starting at 'a') that can be used to distinguish between them.
     *
     * For example, 'John Smith, 2016a' and 'John Smith, 2016b' would refer to two references, one with the
     * year discriminator 'a' and a second with 'b'.
     *
     */
    public string $discriminator {
        set {
            $this->assigning('discriminator', $value);
            $this->discriminator = $value;
        }
    }
    public string $doi;
    public string $id;
    public \ElifeSDK\DTOs\Place $publisher;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant12\AllOfAllOfArticleVorResponseReferencesResponse2Variant12TypeEnum $type;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'author' => $value instanceof \stdClass ? $this->author = new \ElifeSDK\DTOs\Person($value) : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'publisher' => $value instanceof \stdClass ? $this->publisher = new \ElifeSDK\DTOs\Place($value) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant12\AllOfAllOfArticleVorResponseReferencesResponse2Variant12TypeEnum::from($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

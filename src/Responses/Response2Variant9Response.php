<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Response2Variant9Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'articleTitle',
        'authors',
        'date',
        'id',
        'source',
        'type',
        'uri',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"doi":["uri"]}}',
    ];

    protected const array VALIDATION = [
        'articleTitle' => [
            'minLength' => 1,
        ],
        'authors' => [
            'minItems' => 1,
        ],
        'discriminator' => [
            'pattern' => '^[a-z]+$',
        ],
        'source' => [
            'minLength' => 1,
        ],
    ];

    public string $articleTitle {
        set {
            $this->assigning('articleTitle', $value);
            $this->articleTitle = $value;
        }
    }
    /**
     * @var list<mixed>
     */
    public array $authors;
    /**
     * If there are more authors.
     */
    public bool $authorsEtAl;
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
    public string $source {
        set {
            $this->assigning('source', $value);
            $this->source = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant9\AllOfAllOfArticleVorResponseReferencesResponse2Variant9TypeEnum $type;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'articleTitle' => is_string($value) ? $this->articleTitle = $value : parent::assignMember($name, $value),
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'source' => is_string($value) ? $this->source = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant9\AllOfAllOfArticleVorResponseReferencesResponse2Variant9TypeEnum::from($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

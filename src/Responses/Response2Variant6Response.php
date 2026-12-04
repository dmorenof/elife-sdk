<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Response2Variant6Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'articleTitle',
        'authors',
        'date',
        'id',
        'journal',
        'type',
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
        'journal' => [
            'minLength' => 1,
        ],
        'pmid' => [
            'minimum' => 1,
        ],
        'volume' => [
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
    public string $journal {
        set {
            $this->assigning('journal', $value);
            $this->journal = $value;
        }
    }
    public \ElifeSDK\DTOs\OneOfPages $pages;
    /**
     * PubMed identifier.
     *
     */
    public int $pmid {
        set {
            $this->assigning('pmid', $value);
            $this->pmid = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant6\AllOfAllOfArticleVorResponseReferencesResponse2Variant6TypeEnum $type;
    public string $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'articleTitle' => is_string($value) ? $this->articleTitle = $value : parent::assignMember($name, $value),
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'journal' => is_string($value) ? $this->journal = $value : parent::assignMember($name, $value),
            'pmid' => is_int($value) ? $this->pmid = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant6\AllOfAllOfArticleVorResponseReferencesResponse2Variant6TypeEnum::from($value) : parent::assignMember($name, $value),
            'volume' => is_string($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

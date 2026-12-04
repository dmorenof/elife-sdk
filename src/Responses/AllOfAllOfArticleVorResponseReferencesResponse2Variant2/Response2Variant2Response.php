<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfAllOfArticleVorResponseReferencesResponse2Variant2;

final class Response2Variant2Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'bookTitle',
        'chapterTitle',
        'date',
        'id',
        'pages',
        'publisher',
        'type',
    ];

    protected const array VALIDATION = [
        'authors' => [
            'minItems' => 1,
        ],
        'bookTitle' => [
            'minLength' => 1,
        ],
        'chapterTitle' => [
            'minLength' => 1,
        ],
        'discriminator' => [
            'pattern' => '^[a-z]+$',
        ],
        'edition' => [
            'minLength' => 1,
        ],
        'editors' => [
            'minItems' => 1,
        ],
        'pmid' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minLength' => 1,
        ],
    ];

    /**
     * @var list<mixed>
     */
    public array $authors;
    /**
     * If there are more authors.
     */
    public bool $authorsEtAl;
    public string $bookTitle {
        set {
            $this->assigning('bookTitle', $value);
            $this->bookTitle = $value;
        }
    }
    public string $chapterTitle {
        set {
            $this->assigning('chapterTitle', $value);
            $this->chapterTitle = $value;
        }
    }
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
    public string $edition {
        set {
            $this->assigning('edition', $value);
            $this->edition = $value;
        }
    }
    /**
     * @var list<mixed>
     */
    public array $editors;
    /**
     * If there are more editors.
     */
    public bool $editorsEtAl;
    public string $id;
    /**
     * International Standard Book Number.
     *
     */
    public string $isbn;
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
    public \ElifeSDK\DTOs\Place $publisher;
    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant2\AllOfAllOfArticleVorResponseReferencesResponse2Variant2TypeEnum $type;
    public string $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'bookTitle' => is_string($value) ? $this->bookTitle = $value : parent::assignMember($name, $value),
            'chapterTitle' => is_string($value) ? $this->chapterTitle = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'edition' => is_string($value) ? $this->edition = $value : parent::assignMember($name, $value),
            'editorsEtAl' => is_bool($value) ? $this->editorsEtAl = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isbn' => is_string($value) ? $this->isbn = $value : parent::assignMember($name, $value),
            'pmid' => is_int($value) ? $this->pmid = $value : parent::assignMember($name, $value),
            'publisher' => $value instanceof \stdClass ? $this->publisher = new \ElifeSDK\DTOs\Place($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant2\AllOfAllOfArticleVorResponseReferencesResponse2Variant2TypeEnum::from($value) : parent::assignMember($name, $value),
            'volume' => is_string($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

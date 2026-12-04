<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class Book extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'bookTitle',
        'publisher',
    ];

    protected const array VALIDATION = [
        'authors' => [
            'minItems' => 1,
        ],
        'bookTitle' => [
            'minLength' => 1,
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
    /**
     * International Standard Book Number.
     *
     */
    public string $isbn;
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
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'edition' => is_string($value) ? $this->edition = $value : parent::assignMember($name, $value),
            'editorsEtAl' => is_bool($value) ? $this->editorsEtAl = $value : parent::assignMember($name, $value),
            'isbn' => is_string($value) ? $this->isbn = $value : parent::assignMember($name, $value),
            'pmid' => is_int($value) ? $this->pmid = $value : parent::assignMember($name, $value),
            'publisher' => $value instanceof \stdClass ? $this->publisher = new \ElifeSDK\DTOs\Place($value) : parent::assignMember($name, $value),
            'volume' => is_string($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Data set
 */
final class DataSet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'authors',
        'date',
        'id',
        'title',
    ];

    protected const array VALIDATION = [
        'authors' => [
            'minItems' => 1,
        ],
        'dataId' => [
            'minLength' => 1,
        ],
        'date' => [
            'pattern' => '^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$',
        ],
        'details' => [
            'minLength' => 1,
        ],
        'title' => [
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
    public string $dataId {
        set {
            $this->assigning('dataId', $value);
            $this->dataId = $value;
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
    public string $date {
        set {
            $this->assigning('date', $value);
            $this->date = $value;
        }
    }
    public string $details {
        set {
            $this->assigning('details', $value);
            $this->details = $value;
        }
    }
    public string $doi;
    public string $id;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'dataId' => is_string($value) ? $this->dataId = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'details' => is_string($value) ? $this->details = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

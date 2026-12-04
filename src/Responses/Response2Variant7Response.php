<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Response2Variant7Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
        'date',
        'id',
        'inventors',
        'patentType',
        'title',
        'type',
    ];

    protected const array VALIDATION = [
        'assignees' => [
            'minItems' => 1,
        ],
        'country' => [
            'minLength' => 1,
        ],
        'discriminator' => [
            'pattern' => '^[a-z]+$',
        ],
        'inventors' => [
            'minItems' => 1,
        ],
        'number' => [
            'minLength' => 1,
        ],
        'patentType' => [
            'minLength' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    /**
     * @var list<mixed>
     */
    public array $assignees;
    /**
     * If there are more assignees.
     */
    public bool $assigneesEtAl;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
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
    public string $id;
    /**
     * @var list<mixed>
     */
    public array $inventors;
    /**
     * If there are more inventors.
     */
    public bool $inventorsEtAl;
    public string $number {
        set {
            $this->assigning('number', $value);
            $this->number = $value;
        }
    }
    /**
     * For example:
     *   - United States patent
     *
     */
    public string $patentType {
        set {
            $this->assigning('patentType', $value);
            $this->patentType = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant7\AllOfAllOfArticleVorResponseReferencesResponse2Variant7TypeEnum $type;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assigneesEtAl' => is_bool($value) ? $this->assigneesEtAl = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'inventorsEtAl' => is_bool($value) ? $this->inventorsEtAl = $value : parent::assignMember($name, $value),
            'number' => is_string($value) ? $this->number = $value : parent::assignMember($name, $value),
            'patentType' => is_string($value) ? $this->patentType = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseReferencesResponse2Variant7\AllOfAllOfArticleVorResponseReferencesResponse2Variant7TypeEnum::from($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

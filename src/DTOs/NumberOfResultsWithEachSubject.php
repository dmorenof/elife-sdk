<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Number of results with each subject
 */
final class NumberOfResultsWithEachSubject extends \ElifeSDK\DTOs\SubjectSnippet
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
        'results',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 1,
        ],
        'results' => [
            'minimum' => 0,
        ],
    ];

    /**
     * Results
     */
    public int $results {
        set {
            $this->assigning('results', $value);
            $this->results = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'results' => is_int($value) ? $this->results = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

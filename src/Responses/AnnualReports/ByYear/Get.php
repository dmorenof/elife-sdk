<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AnnualReports\ByYear;

/**
 * Annual report
 */
final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'title',
        'uri',
        'year',
    ];

    protected const array VALIDATION = [
        'title' => [
            'minLength' => 1,
        ],
        'year' => [
            'minimum' => 2012,
        ],
    ];

    /**
     * Description of the annual report
     */
    public string $impactStatement;
    /**
     * Format: uri
     */
    public string $pdf;
    /**
     * Title
     */
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    /**
     * Annual report URI
     * Format: uri
     */
    public string $uri;
    /**
     * Year
     */
    public int $year {
        set {
            $this->assigning('year', $value);
            $this->year = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'pdf' => is_string($value) ? $this->pdf = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            'year' => is_int($value) ? $this->year = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

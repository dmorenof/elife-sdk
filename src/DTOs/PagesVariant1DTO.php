<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class PagesVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'first',
        'last',
        'range',
    ];

    protected const array VALIDATION = [
        'first' => [
            'pattern' => '^[A-Za-z0-9\\.]+$',
        ],
        'last' => [
            'pattern' => '^[A-Za-z0-9\\.]+$',
        ],
        'range' => [
            'pattern' => '^([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?)(, ([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?))*$',
        ],
    ];

    /**
     * Page number on which the work starts.
     *
     * For example:
     *   - 8
     *   - D760
     *   - xii
     *
     */
    public string $first {
        set {
            $this->assigning('first', $value);
            $this->first = $value;
        }
    }
    /**
     * Page number on which the work ends. If the work is only on one page, this will be the same as `first`.
     *
     * For example:
     *   - 8
     *   - D714
     *   - xiii
     *
     */
    public string $last {
        set {
            $this->assigning('last', $value);
            $this->last = $value;
        }
    }
    /**
     * Complete page range information for the work. Contains one or more comma-seperated page ranges.
     *
     * `first` contains the first value, `last` the final value.
     *
     * For example:
     *   - 8
     *   - D706–D714
     *   - 8–11, 14–19, 40
     *
     */
    public string $range {
        set {
            $this->assigning('range', $value);
            $this->range = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'first' => is_string($value) ? $this->first = $value : parent::assignMember($name, $value),
            'last' => is_string($value) ? $this->last = $value : parent::assignMember($name, $value),
            'range' => is_string($value) ? $this->range = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

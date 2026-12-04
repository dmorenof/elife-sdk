<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Variant2Variant3Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'articleTitle',
        'authorLine',
        'journal',
        'uri',
    ];

    protected const array VALIDATION = [
        'articleTitle' => [
            'minLength' => 1,
        ],
        'authorLine' => [
            'minLength' => 1,
        ],
        'journal' => [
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
     * For example:
     *   - Ian T Baldwin
     *   - Randy Schekman, Mark Patterson
     *   - Lee R Berger et al.
     *
     */
    public string $authorLine {
        set {
            $this->assigning('authorLine', $value);
            $this->authorLine = $value;
        }
    }
    public string $journal {
        set {
            $this->assigning('journal', $value);
            $this->journal = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfItemsVariant2ResponseVariant3\AllOfItemsVariant2ResponseVariant3TypeEnum $type;
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'articleTitle' => is_string($value) ? $this->articleTitle = $value : parent::assignMember($name, $value),
            'authorLine' => is_string($value) ? $this->authorLine = $value : parent::assignMember($name, $value),
            'journal' => is_string($value) ? $this->journal = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfItemsVariant2ResponseVariant3\AllOfItemsVariant2ResponseVariant3TypeEnum::from($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

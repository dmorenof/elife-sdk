<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class CopyrightVariant1Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'license',
        'statement',
    ];

    protected const array VALIDATION = [
        'statement' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Enums\AllOfAllOfArticlePoaResponseCopyrightResponseVariant1\AllOfAllOfArticlePoaResponseCopyrightResponseVariant1LicenseEnum $license;
    public string $statement {
        set {
            $this->assigning('statement', $value);
            $this->statement = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'license' => is_string($value) ? $this->license = \ElifeSDK\Enums\AllOfAllOfArticlePoaResponseCopyrightResponseVariant1\AllOfAllOfArticlePoaResponseCopyrightResponseVariant1LicenseEnum::from($value) : parent::assignMember($name, $value),
            'statement' => is_string($value) ? $this->statement = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfAllOfArticleVorResponseCopyrightResponseVariant1;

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

    public \ElifeSDK\Enums\AllOfAllOfArticleVorResponseCopyrightResponseVariant1\AllOfAllOfArticleVorResponseCopyrightResponseVariant1LicenseEnum $license;
    public string $statement {
        set {
            $this->assigning('statement', $value);
            $this->statement = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'license' => is_string($value) ? $this->license = \ElifeSDK\Enums\AllOfAllOfArticleVorResponseCopyrightResponseVariant1\AllOfAllOfArticleVorResponseCopyrightResponseVariant1LicenseEnum::from($value) : parent::assignMember($name, $value),
            'statement' => is_string($value) ? $this->statement = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

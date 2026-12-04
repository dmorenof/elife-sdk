<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class CopyrightVariant2Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'holder',
        'license',
        'statement',
    ];

    protected const array VALIDATION = [
        'holder' => [
            'minLength' => 1,
        ],
        'statement' => [
            'minLength' => 1,
        ],
    ];

    public string $holder {
        set {
            $this->assigning('holder', $value);
            $this->holder = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAllOfArticlePoaResponseCopyrightResponseVariant2\AllOfAllOfArticlePoaResponseCopyrightResponseVariant2LicenseEnum $license;
    public string $statement {
        set {
            $this->assigning('statement', $value);
            $this->statement = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'holder' => is_string($value) ? $this->holder = $value : parent::assignMember($name, $value),
            'license' => is_string($value) ? $this->license = \ElifeSDK\Enums\AllOfAllOfArticlePoaResponseCopyrightResponseVariant2\AllOfAllOfArticlePoaResponseCopyrightResponseVariant2LicenseEnum::from($value) : parent::assignMember($name, $value),
            'statement' => is_string($value) ? $this->statement = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Code
 */
final class Code extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'type',
    ];

    protected const array VALIDATION = [
        'code' => [
            'minLength' => 1,
        ],
    ];

    /**
     * Code, contain nessecary indentation and line breaks.
     */
    public string $code {
        set {
            $this->assigning('code', $value);
            $this->code = $value;
        }
    }
    /**
     * For example:
     *   - Python
     *   - Java
     *   - PHP
     *   - JavaScript
     *
     */
    public string $language;
    public \ElifeSDK\Enums\Code\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Code\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

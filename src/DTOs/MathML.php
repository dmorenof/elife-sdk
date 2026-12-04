<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * MathML
 */
final class MathML extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'mathml',
        'type',
    ];

    protected const array VALIDATION = [
        'mathml' => [
            'pattern' => '^<math>[\\s\\S]+</math>$',
        ],
    ];

    public string $id;
    public string $label;
    public string $mathml {
        set {
            $this->assigning('mathml', $value);
            $this->mathml = $value;
        }
    }
    public \ElifeSDK\Enums\MathML\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'mathml' => is_string($value) ? $this->mathml = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\MathML\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

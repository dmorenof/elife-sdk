<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Footnote
 */
final class Footnote33 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"id":["label"],"label":["id"]}}',
    ];

    protected const array VALIDATION = [
        'label' => [
            'minLength' => 1,
        ],
        'text' => [
            'minItems' => 1,
        ],
    ];

    public string $id;
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    public \ElifeSDK\Collections\Footnote33\TextCollection $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

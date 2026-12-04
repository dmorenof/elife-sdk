<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Question
 */
final class Question33 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'answer',
        'question',
        'type',
    ];

    protected const array VALIDATION = [
        'answer' => [
            'minItems' => 1,
        ],
        'question' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Profile29\ContentCollection $answer {
        set {
            $this->assigning('answer', $value);
            $this->answer = $value;
        }
    }
    public string $question {
        set {
            $this->assigning('question', $value);
            $this->question = $value;
        }
    }
    public \ElifeSDK\Enums\Question33\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'question' => is_string($value) ? $this->question = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Question33\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

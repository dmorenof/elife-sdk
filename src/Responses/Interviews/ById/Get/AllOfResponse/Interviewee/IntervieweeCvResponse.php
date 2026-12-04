<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Interviews\ById\Get\AllOfResponse\Interviewee;

final class IntervieweeCvResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'date',
        'text',
    ];

    protected const array VALIDATION = [
        'date' => [
            'minLength' => 1,
        ],
        'text' => [
            'minLength' => 1,
        ],
    ];

    public string $date {
        set {
            $this->assigning('date', $value);
            $this->date = $value;
        }
    }
    public string $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

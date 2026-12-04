<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Tweet
 */
final class Tweet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'accountId',
        'accountLabel',
        'date',
        'id',
        'text',
        'type',
    ];

    protected const array VALIDATION = [
        'date' => [
            'pattern' => '^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$',
        ],
        'text' => [
            'minLength' => 1,
        ],
    ];

    public string $accountId;
    public string $accountLabel;
    public bool $conversation;
    /**
     * A date, where the month and/or day may not be known/available.
     *
     * For example:
     *   - 2016
     *   - 2016-09
     *   - 2016-09-16
     *
     */
    public string $date {
        set {
            $this->assigning('date', $value);
            $this->date = $value;
        }
    }
    public string $id;
    public bool $mediaCard;
    public string $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }
    public \ElifeSDK\Enums\Tweet\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accountId' => is_string($value) ? $this->accountId = $value : parent::assignMember($name, $value),
            'accountLabel' => is_string($value) ? $this->accountLabel = $value : parent::assignMember($name, $value),
            'conversation' => is_bool($value) ? $this->conversation = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mediaCard' => is_bool($value) ? $this->mediaCard = $value : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Tweet\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

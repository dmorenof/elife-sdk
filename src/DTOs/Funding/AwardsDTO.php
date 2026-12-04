<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding;

final class AwardsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'recipients',
        'source',
    ];

    protected const array VALIDATION = [
        'awardId' => [
            'minLength' => 1,
        ],
        'recipients' => [
            'minItems' => 1,
        ],
    ];

    public string $awardId {
        set {
            $this->assigning('awardId', $value);
            $this->awardId = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Collections\Funding\AwardsItem\RecipientsCollection $recipients {
        set {
            $this->assigning('recipients', $value);
            $this->recipients = $value;
        }
    }
    public \ElifeSDK\DTOs\Funding\AwardsItem\SourceDTO $source;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'awardId' => is_string($value) ? $this->awardId = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Has;

/**
 * Has caption
 */
class Caption37 extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Has\Caption37\CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

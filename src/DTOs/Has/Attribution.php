<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Has;

/**
 * Has attribution
 */
class Attribution extends \SDKGenerator\Runtime\DTO
{
    public \ElifeSDK\Collections\StringCollection $attribution;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->attribution = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

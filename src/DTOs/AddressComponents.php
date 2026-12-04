<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Address components
 */
final class AddressComponents extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'minProperties' => 1,
    ];

    protected const array VALIDATION = [
        'country' => [
            'minLength' => 1,
        ],
        'postalCode' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Address\FormattedCollection $area;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public \ElifeSDK\Collections\Address\FormattedCollection $locality;
    public string $postalCode {
        set {
            $this->assigning('postalCode', $value);
            $this->postalCode = $value;
        }
    }
    public \ElifeSDK\Collections\Address\FormattedCollection $streetAddress;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'area' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->area = new \ElifeSDK\Collections\Address\FormattedCollection($value) : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'locality' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->locality = new \ElifeSDK\Collections\Address\FormattedCollection($value) : parent::assignMember($name, $value),
            'postalCode' => is_string($value) ? $this->postalCode = $value : parent::assignMember($name, $value),
            'streetAddress' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->streetAddress = new \ElifeSDK\Collections\Address\FormattedCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

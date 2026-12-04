<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse;

final class MediaContactsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public \ElifeSDK\Collections\Person21\AffiliationsCollection $affiliations;
    public \ElifeSDK\Collections\StringCollection $emailAddresses;
    public \ElifeSDK\DTOs\Name $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }
    public \ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\AllOfMediaContactsItem\PhoneNumbersCollection $phoneNumbers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'affiliations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->affiliations = new \ElifeSDK\Collections\Person21\AffiliationsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Place::class)) : parent::assignMember($name, $value),
            'emailAddresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->emailAddresses = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'name' => $value instanceof \stdClass ? $this->name = new \ElifeSDK\DTOs\Name($value) : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            'phoneNumbers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->phoneNumbers = new \ElifeSDK\Collections\PressPackages\ById\Get\AllOfResponse\AllOfMediaContactsItem\PhoneNumbersCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

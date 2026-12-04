<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Profiles\ById\Get;

/**
 * Profile
 */
final class ProfilesByIdResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
    ];

    protected const array VALIDATION = [
        'id' => [
            'pattern' => '^[a-z0-9-]+$',
        ],
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public \ElifeSDK\Collections\Profiles\ById\Get\AllOfResponse\AllOfResponseAffiliationsCollection $affiliations;
    public \ElifeSDK\Collections\Profiles\ById\Get\AllOfResponse\EmailAddressesCollection $emailAddresses;
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \ElifeSDK\DTOs\Name $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'name' => $value instanceof \stdClass ? $this->name = new \ElifeSDK\DTOs\Name($value) : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

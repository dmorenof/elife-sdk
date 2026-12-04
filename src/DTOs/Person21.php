<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Person
 */
final class Person21 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
        'type',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public \ElifeSDK\Collections\Person21\AffiliationsCollection $affiliations;
    public string $competingInterests;
    public \ElifeSDK\Collections\Person21\EmailAddressesCollection $emailAddresses;
    public string $id;
    public \ElifeSDK\DTOs\IIIFImage3 $image;
    public \ElifeSDK\DTOs\Person21\NameDTO $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $profile;
    public \ElifeSDK\DTOs\ResearchDetails $research;
    public \ElifeSDK\DTOs\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'affiliations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->affiliations = new \ElifeSDK\Collections\Person21\AffiliationsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Place::class)) : parent::assignMember($name, $value),
            'competingInterests' => is_string($value) ? $this->competingInterests = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            'profile' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->profile = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'research' => $value instanceof \stdClass ? $this->research = new \ElifeSDK\DTOs\ResearchDetails($value) : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \ElifeSDK\DTOs\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

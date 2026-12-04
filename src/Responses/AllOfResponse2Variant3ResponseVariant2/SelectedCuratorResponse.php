<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2;

final class SelectedCuratorResponse extends \SDKGenerator\Runtime\DTO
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

    /**
     * If there are more curators.
     */
    public bool $etAl;
    public string $id;
    public \ElifeSDK\DTOs\IIIFImage $image;
    public \ElifeSDK\DTOs\Name $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }
    public \ElifeSDK\DTOs\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'etAl' => is_bool($value) ? $this->etAl = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'name' => $value instanceof \stdClass ? $this->name = new \ElifeSDK\DTOs\Name($value) : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \ElifeSDK\DTOs\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO3Variant2;

final class DTO3Variant2DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'label',
        'tables',
        'type',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'label' => [
            'minLength' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\StringCollection $attribution;
    public \ElifeSDK\Collections\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public string $doi;
    public \ElifeSDK\Collections\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2FootnotesCollection $footnotes;
    public string $id;
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    public \ElifeSDK\Collections\AllOfAssetsDTO3Variant1\SourceDataCollection $sourceData;
    public \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection $tables;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->attribution = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'footnotes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->footnotes = new \ElifeSDK\Collections\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2FootnotesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Footnote33::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'tables' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->tables = new \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection($value) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

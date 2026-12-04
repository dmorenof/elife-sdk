<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Table
 */
final class Table33 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tables',
        'type',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\StringCollection $attribution;
    public \ElifeSDK\Collections\Table33\CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public \ElifeSDK\Collections\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2FootnotesCollection $footnotes;
    public string $id;
    public \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection $tables;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\Table33\TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->attribution = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'footnotes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->footnotes = new \ElifeSDK\Collections\AllOfAssetsDTO3Variant2\AllOfAssetsDTO3Variant2FootnotesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Footnote33::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'tables' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->tables = new \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection($value) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Table33\TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

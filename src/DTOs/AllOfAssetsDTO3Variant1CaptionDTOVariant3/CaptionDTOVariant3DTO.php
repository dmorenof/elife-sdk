<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO3Variant1CaptionDTOVariant3;

final class CaptionDTOVariant3DTO extends \SDKGenerator\Runtime\DTO
{
    public string $id;
    public \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection $tables;
    public \ElifeSDK\Enums\AllOfAssetsDTO3Variant1CaptionDTOVariant3\AllOfAssetsDTO3Variant1CaptionDTOVariant3TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'tables' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->tables = new \ElifeSDK\Collections\CaptionDTOVariant3\CaptionDTOVariant3TablesCollection($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAssetsDTO3Variant1CaptionDTOVariant3\AllOfAssetsDTO3Variant1CaptionDTOVariant3TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

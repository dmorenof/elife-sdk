<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class DataSetsResponse extends \SDKGenerator\Runtime\DTO
{
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $availability;
    public \ElifeSDK\Collections\Article3\DataSets\GeneratedCollection $generated;
    public \ElifeSDK\Collections\Article3\DataSets\GeneratedCollection $used;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'availability' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->availability = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'generated' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->generated = new \ElifeSDK\Collections\Article3\DataSets\GeneratedCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\DataSet3::class)) : parent::assignMember($name, $value),
            'used' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->used = new \ElifeSDK\Collections\Article3\DataSets\GeneratedCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\DataSet3::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

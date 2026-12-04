<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class ContentDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    /**
     * Content
     */
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public string $id;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\ContentDTOVariant1\ContentDTOVariant1TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'content' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->content = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\ContentDTOVariant1\ContentDTOVariant1TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

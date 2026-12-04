<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Covers\Current\Get;

final class CurrentItemsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'image',
        'item',
        'title',
    ];

    protected const array VALIDATION = [
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\IIIFImage $image;
    /**
     * Description of the cover
     */
    public string $impactStatement;
    /**
     * Cover item
     */
    public \ElifeSDK\Responses\Covers\Current\Get\ItemsItem\CurrentItemsItemResponse $item;
    /**
     * Title
     */
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

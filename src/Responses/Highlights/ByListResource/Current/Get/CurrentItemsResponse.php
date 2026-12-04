<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Highlights\ByListResource\Current\Get;

final class CurrentItemsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'item',
        'title',
    ];

    protected const array VALIDATION = [
        'impactStatement' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\IIIFImage $image;
    /**
     * The Impact Statement of the highlight item.
     */
    public string $impactStatement {
        set {
            $this->assigning('impactStatement', $value);
            $this->impactStatement = $value;
        }
    }
    public \ElifeSDK\Responses\Highlights\ByListResource\Current\Get\ItemsItem\CurrentItemsItemResponse $item;
    /**
     * Title
     */
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

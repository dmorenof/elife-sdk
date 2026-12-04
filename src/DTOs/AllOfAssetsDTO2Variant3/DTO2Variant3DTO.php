<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO2Variant3;

final class DTO2Variant3DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'height',
        'label',
        'sources',
        'type',
        'width',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'height' => [
            'minimum' => 1,
        ],
        'label' => [
            'minLength' => 1,
        ],
        'sources' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
        'width' => [
            'minimum' => 1,
        ],
    ];

    public \ElifeSDK\Collections\StringCollection $attribution;
    public bool $autoplay;
    public \ElifeSDK\Collections\AllOfAssetsDTO2Variant3\AllOfAssetsDTO2Variant3CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public string $doi;
    public int $height {
        set {
            $this->assigning('height', $value);
            $this->height = $value;
        }
    }
    public string $id;
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    public bool $loop;
    public \ElifeSDK\DTOs\IIIFImage $placeholder;
    public \ElifeSDK\Collections\AllOfAssetsDTO2Variant1\SourceDataCollection $sourceData;
    public \ElifeSDK\Collections\AllOfAssetsDTO2Variant3\AllOfAssetsDTO2Variant3SourcesCollection $sources {
        set {
            $this->assigning('sources', $value);
            $this->sources = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAssetsDTO2Variant3\AllOfAssetsDTO2Variant3TypeEnum $type;
    public int $width {
        set {
            $this->assigning('width', $value);
            $this->width = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->attribution = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'autoplay' => is_bool($value) ? $this->autoplay = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'height' => is_int($value) ? $this->height = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'loop' => is_bool($value) ? $this->loop = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAssetsDTO2Variant3\AllOfAssetsDTO2Variant3TypeEnum::from($value) : parent::assignMember($name, $value),
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

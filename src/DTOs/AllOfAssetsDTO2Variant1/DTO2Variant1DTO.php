<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO2Variant1;

final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'image',
        'label',
        'type',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'inline' => [
            'jsonSchema' => '{"enum":[false]}',
        ],
        'label' => [
            'minLength' => 1,
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\AllOfAssetsDTO2Variant1\AllOfAssetsDTO2Variant1CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public string $doi;
    public string $id;
    public \ElifeSDK\DTOs\IIIFImage $image;
    public mixed $inline {
        set {
            $this->assigning('inline', $value);
            $this->inline = $value;
        }
    }
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    public \ElifeSDK\Collections\AllOfAssetsDTO2Variant1\SourceDataCollection $sourceData;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfAssetsDTO2Variant1\AllOfAssetsDTO2Variant1TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfAssetsDTO2Variant1\AllOfAssetsDTO2Variant1TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

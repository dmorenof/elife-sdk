<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Video
 */
final class Video33 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'height',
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
    public \ElifeSDK\Collections\Video33\CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public int $height {
        set {
            $this->assigning('height', $value);
            $this->height = $value;
        }
    }
    public string $id;
    public bool $loop;
    public \ElifeSDK\DTOs\IIIFImage $placeholder;
    public \ElifeSDK\Collections\Video33\SourcesCollection $sources {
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
    public \ElifeSDK\Enums\Video33\TypeEnum $type;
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
            'height' => is_int($value) ? $this->height = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'loop' => is_bool($value) ? $this->loop = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Video33\TypeEnum::from($value) : parent::assignMember($name, $value),
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

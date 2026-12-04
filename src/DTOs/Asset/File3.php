<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Asset;

/**
 * Asset file
 */
final class File3 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filename',
        'id',
        'label',
        'mediaType',
        'uri',
    ];

    protected const array VALIDATION = [
        'caption' => [
            'minItems' => 1,
        ],
        'filename' => [
            'pattern' => '^[A-Za-z0-9_. ()-]+\\.[a-z0-9]+$',
        ],
        'label' => [
            'minLength' => 1,
        ],
        'mediaType' => [
            'pattern' => '^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$',
        ],
        'title' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\StringCollection $attribution;
    public \ElifeSDK\Collections\Asset\File3\CaptionCollection $caption {
        set {
            $this->assigning('caption', $value);
            $this->caption = $value;
        }
    }
    public string $doi;
    public string $filename {
        set {
            $this->assigning('filename', $value);
            $this->filename = $value;
        }
    }
    public string $id;
    public string $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    public string $mediaType {
        set {
            $this->assigning('mediaType', $value);
            $this->mediaType = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->attribution = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'filename' => is_string($value) ? $this->filename = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'mediaType' => is_string($value) ? $this->mediaType = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

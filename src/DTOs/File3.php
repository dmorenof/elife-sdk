<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * File
 */
final class File3 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filename',
        'mediaType',
        'uri',
    ];

    protected const array VALIDATION = [
        'filename' => [
            'pattern' => '^[A-Za-z0-9_. ()-]+\\.[a-z0-9]+$',
        ],
        'mediaType' => [
            'pattern' => '^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$',
        ],
    ];

    public string $filename {
        set {
            $this->assigning('filename', $value);
            $this->filename = $value;
        }
    }
    public string $mediaType {
        set {
            $this->assigning('mediaType', $value);
            $this->mediaType = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'filename' => is_string($value) ? $this->filename = $value : parent::assignMember($name, $value),
            'mediaType' => is_string($value) ? $this->mediaType = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

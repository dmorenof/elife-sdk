<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant7;

final class AllOfResponse2Variant3ResponseVariant7SourcesResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'mediaType',
        'uri',
    ];

    protected const array VALIDATION = [
        'mediaType' => [
            'schema' => true,
            'jsonSchema' => '{"allOf":[{"type":"string","pattern":"^([a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+\\/[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+=(([a-zA-Z0-9\\\\.\\\\-]+)|(\\".+\\")))*$"},{"pattern":"^audio\\/"}]}',
        ],
        'uri' => [
            'pattern' => '^https://',
        ],
    ];

    public mixed $mediaType {
        set {
            $this->assigning('mediaType', $value);
            $this->mediaType = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $uri {
        set {
            $this->assigning('uri', $value);
            $this->uri = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

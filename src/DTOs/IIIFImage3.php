<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * IIIF image
 */
final class IIIFImage3 extends \ElifeSDK\DTOs\Has\Attribution
{
    public const array REQUIRED_FIELDS = [
        'alt',
        'size',
        'source',
        'uri',
    ];

    protected const array VALIDATION = [
        'uri' => [
            'pattern' => '^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$',
        ],
    ];

    public string $alt;
    public \ElifeSDK\DTOs\FocalPoint $focalPoint;
    public \ElifeSDK\DTOs\IIIFImage3\SizeDTO $size;
    public \ElifeSDK\DTOs\File3 $source;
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
            'alt' => is_string($value) ? $this->alt = $value : parent::assignMember($name, $value),
            'focalPoint' => $value instanceof \stdClass ? $this->focalPoint = new \ElifeSDK\DTOs\FocalPoint($value) : parent::assignMember($name, $value),
            'source' => $value instanceof \stdClass ? $this->source = new \ElifeSDK\DTOs\File3($value) : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

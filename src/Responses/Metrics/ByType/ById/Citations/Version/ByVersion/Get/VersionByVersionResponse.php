<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Metrics\ByType\ById\Citations\Version\ByVersion\Get;

final class VersionByVersionResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'citations',
        'service',
        'uri',
    ];

    protected const array VALIDATION = [
        'citations' => [
            'minimum' => 0,
        ],
        'service' => [
            'minLength' => 1,
        ],
    ];

    public int $citations {
        set {
            $this->assigning('citations', $value);
            $this->citations = $value;
        }
    }
    public string $service {
        set {
            $this->assigning('service', $value);
            $this->service = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'citations' => is_int($value) ? $this->citations = $value : parent::assignMember($name, $value),
            'service' => is_string($value) ? $this->service = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

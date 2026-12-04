<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Bioprotocol\Article\ById\Get;

final class ByIdItemsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'sectionId',
        'status',
        'title',
        'uri',
    ];

    protected const array VALIDATION = [
        'uri' => [
            'pattern' => '^https://',
        ],
    ];

    /**
     * reference to article's section ID. Looks like 's4-1'
     */
    public string $sectionId;
    /**
     * true when remote BioProtocol data available
     */
    public bool $status;
    /**
     * section title, looks like 'Isolation of LDs and treatments'
     */
    public string $title;
    /**
     * remote path to protocol data at BioProtocol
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
            'sectionId' => is_string($value) ? $this->sectionId = $value : parent::assignMember($name, $value),
            'status' => is_bool($value) ? $this->status = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Errors\Digests\ById;

/**
 * Error
 *
 * [Problem Details for HTTP APIs](https://tools.ietf.org/html/rfc7807)
 */
final class PutStatus400Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'title',
    ];

    protected const array VALIDATION = [
        'type' => [
            'schema' => true,
            'jsonSchema' => '{"type":"string","oneOf":[{"enum":["about:blank"]},{"format":"uri"}]}',
        ],
    ];

    /**
     * An human-readable explanation specific to this occurrence of the problem
     */
    public string $detail;
    /**
     * A short, human-readable summary of the problem type
     */
    public string $title;
    /**
     * A URI reference that identifies the problem type
     */
    public string $type {
        set {
            $this->assigning('type', $value);
            $this->type = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'detail' => is_string($value) ? $this->detail = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

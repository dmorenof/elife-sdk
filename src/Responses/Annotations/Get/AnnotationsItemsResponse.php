<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Annotations\Get;

final class AnnotationsItemsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'access',
        'created',
        'document',
        'id',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Enums\Annotations\Get\ItemsItem\ItemsItemAccessEnum $access;
    /**
     * IDs of previous annotations in this thread (oldest first)
     */
    public \ElifeSDK\Collections\StringCollection $ancestors;
    public \ElifeSDK\Collections\Annotations\Get\ItemsItem\ItemsItemContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    /**
     * Created date (UTC)
     * Format: date-time
     */
    public string $created;
    public \ElifeSDK\DTOs\AnnotatedDocument $document;
    /**
     * Highlighted text
     */
    public string $highlight;
    /**
     * Annotation ID
     */
    public string $id;
    /**
     * Created date (UTC)
     * Format: date-time
     */
    public string $updated;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'access' => is_string($value) ? $this->access = \ElifeSDK\Enums\Annotations\Get\ItemsItem\ItemsItemAccessEnum::from($value) : parent::assignMember($name, $value),
            'ancestors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->ancestors = new \ElifeSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'created' => is_string($value) ? $this->created = $value : parent::assignMember($name, $value),
            'document' => $value instanceof \stdClass ? $this->document = new \ElifeSDK\DTOs\AnnotatedDocument($value) : parent::assignMember($name, $value),
            'highlight' => is_string($value) ? $this->highlight = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class DecisionLetterResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'description',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
        'description' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Article\VoRSnippet2\ElifeAssessment\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public string $doi;
    public string $id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->description = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

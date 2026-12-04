<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseAuthorResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\Article\VoRSnippet2\ElifeAssessment\ContentCollection $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public string $doi;
    public string $id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

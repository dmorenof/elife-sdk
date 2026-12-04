<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class ElifeAssessmentResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'title',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
        'strength' => [
            'minItems' => 1,
        ],
        'title' => [
            'minLength' => 1,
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
    /**
     * Format: uri
     */
    public string $scietyUri;
    public \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\ElifeAssessment\ElifeAssessmentSignificanceCollection $significance;
    public \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\ElifeAssessment\ElifeAssessmentStrengthCollection $strength {
        set {
            $this->assigning('strength', $value);
            $this->strength = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'scietyUri' => is_string($value) ? $this->scietyUri = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

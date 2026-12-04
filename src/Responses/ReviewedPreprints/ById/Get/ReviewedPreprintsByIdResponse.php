<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\ReviewedPreprints\ById\Get;

/**
 * Reviewed preprint post
 */
final class ReviewedPreprintsByIdResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'authorLine' => [
            'minLength' => 1,
        ],
        'curationLabels' => [
            'uniqueItems' => true,
        ],
        'elocationId' => [
            'minLength' => 1,
        ],
        'image' => [
            'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
        ],
        'indexContent' => [
            'minLength' => 1,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
        'title' => [
            'minLength' => 1,
        ],
        'titlePrefix' => [
            'minLength' => 1,
        ],
        'version' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minimum' => 1,
        ],
    ];

    /**
     * For example:
     *     - Ian T Baldwin
     *     - Randy Schekman, Mark Patterson
     *     - Lee R Berger, John Hawks ... Scott A Williams
     *
     */
    public string $authorLine {
        set {
            $this->assigning('authorLine', $value);
            $this->authorLine = $value;
        }
    }
    public \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection $curationLabels {
        set {
            $this->assigning('curationLabels', $value);
            $this->curationLabels = $value;
        }
    }
    public string $doi;
    public \ElifeSDK\Responses\ReviewedPreprints\ById\Get\AllOfResponse\ElifeAssessmentResponse $elifeAssessment;
    public string $elocationId {
        set {
            $this->assigning('elocationId', $value);
            $this->elocationId = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Responses\ReviewedPreprints\ById\Get\AllOfResponse\AllOfResponseImageResponse $image {
        set {
            $this->assigning('image', $value);
            $this->image = $value;
        }
    }
    /**
     * Content to be indexed
     */
    public string $indexContent {
        set {
            $this->assigning('indexContent', $value);
            $this->indexContent = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $pdf;
    /**
     * Date and time this reviewed-preprint was first published.
     * Not present if 'stage' is 'preview'.
     *
     * Format: date-time
     */
    public string $published;
    /**
     * Date and time this reviewed-preprint was first published.
     * Not present if 'stage' is 'preview'.
     *
     * Format: date-time
     */
    public string $reviewedDate;
    public \ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\AllOfResponseStageEnum $stage;
    public \ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\AllOfResponseStatusEnum $status;
    /**
     * Date and time this reviewed-preprint was first published.
     * Not present if 'stage' is 'preview'.
     *
     * Format: date-time
     */
    public string $statusDate;
    public \ElifeSDK\Collections\Article\Snippet\SubjectsCollection $subjects {
        set {
            $this->assigning('subjects', $value);
            $this->subjects = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public string $titlePrefix {
        set {
            $this->assigning('titlePrefix', $value);
            $this->titlePrefix = $value;
        }
    }
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }
    /**
     * Date and time this reviewed-preprint was first published.
     * Not present if 'stage' is 'preview'.
     *
     * Format: date-time
     */
    public string $versionDate;
    public int $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorLine' => is_string($value) ? $this->authorLine = $value : parent::assignMember($name, $value),
            'curationLabels' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->curationLabels = new \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection($value) : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'elocationId' => is_string($value) ? $this->elocationId = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'indexContent' => is_string($value) ? $this->indexContent = $value : parent::assignMember($name, $value),
            'pdf' => is_string($value) ? $this->pdf = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'reviewedDate' => is_string($value) ? $this->reviewedDate = $value : parent::assignMember($name, $value),
            'stage' => is_string($value) ? $this->stage = \ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\AllOfResponseStageEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\AllOfResponseStatusEnum::from($value) : parent::assignMember($name, $value),
            'statusDate' => is_string($value) ? $this->statusDate = $value : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'titlePrefix' => is_string($value) ? $this->titlePrefix = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            'versionDate' => is_string($value) ? $this->versionDate = $value : parent::assignMember($name, $value),
            'volume' => is_int($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class Variant1Variant1Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'doi',
        'elocationId',
        'id',
        'stage',
        'title',
        'type',
        'version',
        'volume',
    ];

    protected const array PROPERTY_MAP = [
        'abstract' => 'abstract_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'abstract_' => 'abstract',
    ];

    protected const array VALIDATION = [
        'authorLine' => [
            'minLength' => 1,
        ],
        'elocationId' => [
            'minLength' => 1,
        ],
        'image' => [
            'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
        ],
        'researchOrganisms' => [
            'uniqueItems' => true,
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

    public \ElifeSDK\DTOs\AbstractDTO $abstract_;
    /**
     * For example:
     *   - Ian T Baldwin
     *   - Randy Schekman, Mark Patterson
     *   - Lee R Berger et al.
     *
     */
    public string $authorLine {
        set {
            $this->assigning('authorLine', $value);
            $this->authorLine = $value;
        }
    }
    public string $doi;
    public string $elocationId {
        set {
            $this->assigning('elocationId', $value);
            $this->elocationId = $value;
        }
    }
    public string $id;
    public \ElifeSDK\Responses\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1ImageResponse $image {
        set {
            $this->assigning('image', $value);
            $this->image = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $pdf;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection $researchOrganisms {
        set {
            $this->assigning('researchOrganisms', $value);
            $this->researchOrganisms = $value;
        }
    }
    public \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1StageEnum $stage;
    public \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1StatusEnum $status;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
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
    public \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1TypeEnum $type;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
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
            'abstract' => $value instanceof \stdClass ? $this->abstract_ = new \ElifeSDK\DTOs\AbstractDTO($value) : parent::assignMember($name, $value),
            'authorLine' => is_string($value) ? $this->authorLine = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'elocationId' => is_string($value) ? $this->elocationId = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'pdf' => is_string($value) ? $this->pdf = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'researchOrganisms' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->researchOrganisms = new \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection($value) : parent::assignMember($name, $value),
            'stage' => is_string($value) ? $this->stage = \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1StageEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1StatusEnum::from($value) : parent::assignMember($name, $value),
            'statusDate' => is_string($value) ? $this->statusDate = $value : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'titlePrefix' => is_string($value) ? $this->titlePrefix = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\AllOfItemsVariant1ResponseVariant1\AllOfItemsVariant1ResponseVariant1TypeEnum::from($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            'versionDate' => is_string($value) ? $this->versionDate = $value : parent::assignMember($name, $value),
            'volume' => is_int($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

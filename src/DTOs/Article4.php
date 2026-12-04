<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Article
 */
final class Article4 extends \ElifeSDK\DTOs\Article\Snippet
{
    public const array REQUIRED_FIELDS = [
        'copyright',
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

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}',
    ];

    protected const array VALIDATION = [
        'authorLine' => [
            'minLength' => 1,
        ],
        'authors' => [
            'minItems' => 1,
        ],
        'elocationId' => [
            'minLength' => 1,
        ],
        'ethics' => [
            'minItems' => 1,
        ],
        'image' => [
            'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
        ],
        'issue' => [
            'minimum' => 1,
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
    public \ElifeSDK\Collections\Article3\AdditionalFilesCollection $additionalFiles;
    /**
     * @var list<mixed>
     */
    public array $authors;
    public \ElifeSDK\DTOs\Article4\CopyrightDTO $copyright;
    public \ElifeSDK\DTOs\Article4\DataSetsDTO $dataSets;
    public \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection $ethics {
        set {
            $this->assigning('ethics', $value);
            $this->ethics = $value;
        }
    }
    public \ElifeSDK\DTOs\Funding2 $funding;
    public int $issue {
        set {
            $this->assigning('issue', $value);
            $this->issue = $value;
        }
    }
    public \ElifeSDK\Collections\Article\ReviewersCollection $reviewers;
    /**
     * Format: uri
     */
    public string $xml;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'abstract' => $value instanceof \stdClass ? $this->abstract_ = new \ElifeSDK\DTOs\AbstractDTO($value) : parent::assignMember($name, $value),
            'ethics' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->ethics = new \ElifeSDK\Collections\ContentDTOVariant1\ContentDTOVariant1ContentCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'funding' => $value instanceof \stdClass ? $this->funding = new \ElifeSDK\DTOs\Funding2($value) : parent::assignMember($name, $value),
            'issue' => is_int($value) ? $this->issue = $value : parent::assignMember($name, $value),
            'xml' => is_string($value) ? $this->xml = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

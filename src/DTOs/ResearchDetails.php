<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Research details
 */
final class ResearchDetails extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'expertises',
        'focuses',
    ];

    protected const array VALIDATION = [
        'expertises' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'focuses' => [
            'uniqueItems' => true,
        ],
        'organisms' => [
            'uniqueItems' => true,
        ],
    ];

    public \ElifeSDK\Collections\Article\Snippet\SubjectsCollection $expertises {
        set {
            $this->assigning('expertises', $value);
            $this->expertises = $value;
        }
    }
    public \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection $focuses {
        set {
            $this->assigning('focuses', $value);
            $this->focuses = $value;
        }
    }
    public \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection $organisms {
        set {
            $this->assigning('organisms', $value);
            $this->organisms = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expertises' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->expertises = new \ElifeSDK\Collections\Article\Snippet\SubjectsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'focuses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->focuses = new \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection($value) : parent::assignMember($name, $value),
            'organisms' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->organisms = new \ElifeSDK\Collections\Article\Snippet\ResearchOrganismsCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

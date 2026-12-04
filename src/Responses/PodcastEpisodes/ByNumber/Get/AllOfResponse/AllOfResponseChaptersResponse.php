<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get\AllOfResponse;

final class AllOfResponseChaptersResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'number',
        'time',
        'title',
    ];

    protected const array VALIDATION = [
        'number' => [
            'minimum' => 1,
        ],
        'time' => [
            'minimum' => 0,
        ],
    ];

    public \ElifeSDK\Collections\PodcastEpisodes\ByNumber\Get\AllOfResponse\AllOfChaptersItem\AllOfChaptersItemContentCollection $content;
    /**
     * Description of the chapter
     */
    public string $impactStatement;
    public string $longTitle;
    public int $number {
        set {
            $this->assigning('number', $value);
            $this->number = $value;
        }
    }
    public int $time {
        set {
            $this->assigning('time', $value);
            $this->time = $value;
        }
    }
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'longTitle' => is_string($value) ? $this->longTitle = $value : parent::assignMember($name, $value),
            'number' => is_int($value) ? $this->number = $value : parent::assignMember($name, $value),
            'time' => is_int($value) ? $this->time = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

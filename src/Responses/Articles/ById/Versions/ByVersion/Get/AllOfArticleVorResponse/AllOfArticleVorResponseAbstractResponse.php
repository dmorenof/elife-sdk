<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseAbstractResponse extends \SDKGenerator\Runtime\DTO
{
    public string $doi;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Person21;

final class NameDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * The given names of the person.
     *
     * For example:
     *     - Randy
     *
     */
    public mixed $givenNames;
    /**
     * The surname of the person.
     *
     * For example:
     *     - Schekman
     *
     */
    public mixed $surname;
}

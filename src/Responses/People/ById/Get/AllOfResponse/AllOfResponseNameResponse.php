<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\People\ById\Get\AllOfResponse;

final class AllOfResponseNameResponse extends \SDKGenerator\Runtime\DTO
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

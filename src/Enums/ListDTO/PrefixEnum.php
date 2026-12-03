<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\ListDTO;

enum PrefixEnum: string
{
    case AlphaLower = 'alpha-lower';
    case AlphaUpper = 'alpha-upper';
    case Bullet = 'bullet';
    case None = 'none';
    case Number = 'number';
    case RomanLower = 'roman-lower';
    case RomanUpper = 'roman-upper';
}

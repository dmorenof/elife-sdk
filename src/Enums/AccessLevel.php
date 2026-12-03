<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

enum AccessLevel: string
{
    case Public_ = 'public';
    case Restricted = 'restricted';
}

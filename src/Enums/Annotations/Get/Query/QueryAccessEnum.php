<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Annotations\Get\Query;

enum QueryAccessEnum: string
{
    case Public_ = 'public';
    case Restricted = 'restricted';
}

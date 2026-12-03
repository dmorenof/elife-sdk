<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Events\Get\Query;

enum QueryShowEnum: string
{
    case All = 'all';
    case Closed = 'closed';
    case Open = 'open';
}

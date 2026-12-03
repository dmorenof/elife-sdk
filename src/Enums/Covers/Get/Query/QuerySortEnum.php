<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Covers\Get\Query;

enum QuerySortEnum: string
{
    case Date = 'date';
    case PageViews = 'page-views';
}

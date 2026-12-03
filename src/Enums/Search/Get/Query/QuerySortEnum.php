<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Search\Get\Query;

enum QuerySortEnum: string
{
    case Date = 'date';
    case Relevance = 'relevance';
}

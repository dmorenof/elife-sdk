<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Article\VoRSnippet10\ElifeAssessment;

enum SignificanceEnum: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case Useful = 'useful';
    case Valuable = 'valuable';
}

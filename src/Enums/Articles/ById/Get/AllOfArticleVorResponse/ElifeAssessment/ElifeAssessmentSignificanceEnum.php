<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Articles\ById\Get\AllOfArticleVorResponse\ElifeAssessment;

enum ElifeAssessmentSignificanceEnum: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case Useful = 'useful';
    case Valuable = 'valuable';
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\ElifeAssessment;

enum ElifeAssessmentSignificanceEnum: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case Useful = 'useful';
    case Valuable = 'valuable';
}

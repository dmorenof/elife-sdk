<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse\ElifeAssessment;

enum ElifeAssessmentStrengthEnum: string
{
    case Compelling = 'compelling';
    case Convincing = 'convincing';
    case Exceptional = 'exceptional';
    case Inadequate = 'inadequate';
    case Incomplete = 'incomplete';
    case Solid = 'solid';
}

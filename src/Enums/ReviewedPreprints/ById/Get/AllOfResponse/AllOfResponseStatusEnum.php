<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse;

enum AllOfResponseStatusEnum: string
{
    case Final_ = 'final';
    case Reviewed = 'reviewed';
}

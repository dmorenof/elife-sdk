<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\ReviewedPreprints\ById\Get\AllOfResponse;

enum AllOfResponseStageEnum: string
{
    case Preview = 'preview';
    case Published = 'published';
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Articles\ById\Get\AllOfArticlePoaResponse;

enum AllOfArticlePoaResponseStageEnum: string
{
    case Preview = 'preview';
    case Published = 'published';
}

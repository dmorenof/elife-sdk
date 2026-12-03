<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Article\Snippet;

enum StageEnum: string
{
    case Preview = 'preview';
    case Published = 'published';
}

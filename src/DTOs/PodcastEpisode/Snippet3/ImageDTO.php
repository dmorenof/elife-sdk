<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisode\Snippet3;

final class ImageDTO extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'thumbnail',
    ];

    public \ElifeSDK\DTOs\IIIFImage $thumbnail;
}

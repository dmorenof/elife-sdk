<?php

declare(strict_types=1);

namespace ElifeSDK\Resources;

final class PodcastEpisodes extends \ElifeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/podcast-episodes',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\PodcastEpisodes\\Get',
        'responseMediaType' => 'application/vnd.elife.podcast-episode-list+json;version=1',
        'querySerialization' => [
            'containing[]' => 'multi',
        ],
    ];

    /**
     * Get a list of episodes, sorted by number.
     */
    public function get(?\ElifeSDK\GetParams\PodcastEpisodes $params = null): \ElifeSDK\Responses\PodcastEpisodes\Get
    {
        /** @var \ElifeSDK\Responses\PodcastEpisodes\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_NUMBER = [
        'method' => 'GET',
        'path' => '/podcast-episodes/{number}',
        'security' => [
            [],
            [
                'api-key' => [],
            ],
        ],
        'errors' => [
            404 => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
            410 => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
            410 => [
                'type' => '\\ElifeSDK\\Responses\\Errors\\Status410Response',
                'schemaNullable' => false,
                'mediaType' => 'application/problem+json',
            ],
        ],
        'responseType' => '\\ElifeSDK\\Responses\\PodcastEpisodes\\ByNumber\\Get\\PodcastEpisodesByNumberResponse',
        'responseMediaType' => 'application/vnd.elife.podcast-episode+json;version=1',
        'validation' => [
            'number' => [
                'minimum' => 1,
            ],
        ],
    ];

    /**
     * Get an episode.
     */
    public function getByNumber(int $number): \ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get\PodcastEpisodesByNumberResponse
    {
        /** @var \ElifeSDK\Responses\PodcastEpisodes\ByNumber\Get\PodcastEpisodesByNumberResponse $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_NUMBER), path: ['number' => $number]);
        return $result;
    }
}

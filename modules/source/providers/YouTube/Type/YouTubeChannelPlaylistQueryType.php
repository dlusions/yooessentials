<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\YouTube\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\AbstractQueryType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;
use ZOOlanders\YOOessentials\Source\Provider\YouTube\YouTubeChannelSource;
use ZOOlanders\YOOessentials\Source\Provider\YouTube\YouTubeController;

class YouTubeChannelPlaylistQueryType extends AbstractQueryType implements HasSourceInterface
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const MIN_CACHE_TIME = 3600;

    public function name(): string
    {
        $id = $this->source->id();

        return "youtubeChannelPlaylist_{$id}_query";
    }

    public function label(): string
    {
        return "{$this->source()->name()} Playlist";
    }

    public static function getCacheKey(): string
    {
        return 'youtube-channel-playlist';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => YouTubePlaylistType::TYPE_NAME,

                    'args' => [
                        'playlist_id' => [
                            'type' => 'String',
                        ],
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],

                    'metadata' => [
                        'group' => 'YouTube',
                        'label' => $this->label(),
                        'fields' => [
                            'playlist_id' => [
                                'label' => 'Playlist',
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'The playlist which content to fetch.',
                                'endpoint' => YouTubeController::GET_CHANNEL_PLAYLISTS_ENDPOINT,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],

                            'cache' => $this->cacheField(),
                        ],
                    ],

                    'extensions' => [
                        'call' => [
                            'func' => __CLASS__ . '::resolve',
                            'args' => [
                                'source_id' => $this->source->id(),
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function resolve($root, array $args)
    {
        /** @var YouTubeChannelSource */
        $source = self::loadSource($args, YouTubeChannelSource::class);

        $playlistId = $args['playlist_id'] ?? null;

        if (!$source || !$playlistId) {
            return;
        }

        return self::resolveFromCache($source, $args, function () use ($source, $args, $playlistId) {
            $playlist = $source->api()->playlists(['id' => $playlistId])['items'][0] ?? [];
            $playlist['videos'] = $source->api()->playlistVideos($playlistId)['items'] ?? [];

            return $playlist;
        });
    }
}

<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\app;
use YOOtheme\File;
use YOOtheme\Str;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Source\SourceService;
use ZOOlanders\YOOessentials\Source\Provider\Csv\CsvSource;
use ZOOlanders\YOOessentials\Config\ConfigEncrypter;
use ZOOlanders\YOOessentials\Util\Arr;

return [
    'nodes' => [
        // convert filters source to source_extended custom prop query
        '1.7.0-beta.4' => function ($node) {
            if (!Str::startsWith($node->source->query->name ?? '', ['databaseRecord', 'fileCSV'])) {
                return;
            }

            foreach (['filters', 'ordering'] as $arg) {
                foreach ($node->source->query->arguments->{$arg} ?? [] as $condition) {
                    if (!isset($condition->source->query)) {
                        continue;
                    }

                    $condition->source_extended = (object) ['props' => (object) []];

                    foreach ($condition->source->props ?? [] as $name => $prop) {
                        $prop->query = $condition->source->query;
                        $condition->source_extended->props->{$name} = $prop;
                    }

                    unset($condition->source);
                }
            }
        },
    ],

    'config' => [
        // Move external db connections to dedicated auths
        '2.1.0.beta.2' => function ($config) {
            $sources = Arr::get($config, SourceService::SOURCES_CONFIG_KEY, []);

            if (empty($sources)) {
                return $config;
            }

            /** @var ConfigEncrypter */
            $encrypter = app(ConfigEncrypter::class);

            // move database custom connections to db driver
            $sources = array_map(function (array $sourceConfig) use (&$config, $encrypter) {
                if ($sourceConfig['provider'] !== 'database') {
                    return $sourceConfig;
                }

                if (!($sourceConfig['external'] ?? false)) {
                    return $sourceConfig;
                }

                $keysToMove = ['db_user', 'db_password', 'db_port', 'db_host'];

                $connectionConfig = Arr::pick($sourceConfig, $keysToMove);

                if (empty($connectionConfig)) {
                    return $sourceConfig;
                }

                foreach ($keysToMove as $key) {
                    unset($sourceConfig[$key]);
                }

                $auths = Arr::get($config, AuthManager::AUTHS_CONFIG_KEY) ?? [];

                $connectionConfig['driver'] = 'database';
                $connectionConfig['id'] = uniqid();
                $connectionConfig['db_password'] = $encrypter->encrypt($connectionConfig['db_password']);

                $sourceConfig['db_connection'] = $connectionConfig['id'];

                $auths[] = $connectionConfig;

                Arr::set($config, AuthManager::AUTHS_CONFIG_KEY, $auths);

                return $sourceConfig;
            }, $sources);

            Arr::set($config, SourceService::SOURCES_CONFIG_KEY, $sources);

            return $config;
        },

        '1.6.0-beta' => function ($config) {
            $sources = Arr::get($config, SourceService::SOURCES_CONFIG_KEY, []);

            if (empty($sources)) {
                return $config;
            }

            // remove corrupted data from source config
            foreach ($sources as $i => $sourceConfig) {
                $sources[$i] = array_filter(
                    $sourceConfig,
                    function ($key) {
                        return !is_int($key);
                    },
                    ARRAY_FILTER_USE_KEY
                );
            }

            // remove any invalid source
            $sources = array_values(
                array_filter($sources, function ($value) {
                    return array_key_exists('provider', $value);
                })
            );

            // add ID to sources created before the id standard
            foreach ($sources as &$sourceConfig) {
                $createdOn = $sourceConfig['_meta']['created_on'] ?? null;

                if ($createdOn !== null) {
                    continue;
                }

                switch ($sourceConfig['provider']) {
                    case 'csv':
                        $source = new CsvSource($sourceConfig);

                        $file = $source->config('file');

                        if ($file and !Str::startsWith($file, '~')) {
                            $file = "~/$file";
                        }

                        if (!File::exists($file)) {
                            $file = null;
                        }

                        $sourceConfig['id'] = sha1($file ?? '');

                        break;
                    case 'instagram':
                        $sourceConfig['id'] = ($sourceConfig['user_id'] ?? '') . ($sourceConfig['page_id'] ?? '');

                        break;
                    case 'google_sheet':
                        $sourceConfig['id'] = $sourceConfig['sheet_id'] ?? '';

                        break;
                    case 'database':
                        $sourceConfig['id'] = sha1(json_encode($sourceConfig) ?: '');

                        break;
                    default:
                        $sourceConfig['id'] = uniqid();

                        break;
                }
            }

            // rename user_id as account
            foreach ($sources as &$sourceConfig) {
                if (!in_array($sourceConfig['provider'], ['google_sheet', 'instagram'])) {
                    continue;
                }

                if (isset($sourceConfig['user_id'])) {
                    $sourceConfig['account'] = $sourceConfig['user_id'];
                    unset($sourceConfig['user_id']);
                }
            }

            Arr::set($config, SourceService::SOURCES_CONFIG_KEY, $sources);

            return $config;
        },
    ],
];

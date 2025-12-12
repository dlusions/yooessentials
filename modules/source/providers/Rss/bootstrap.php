<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Rss;

return [
    'routes' => [['post', RssController::PRESAVE_ENDPOINT, RssController::class . '@presave']],

    'yooessentials-sources' => [
        'rss' => RssSource::class,
    ],

    'services' => [
        RssService::class => '',
    ],
];

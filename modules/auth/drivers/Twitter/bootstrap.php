<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Twitter;

return [
    'routes' => [
        ['post', TwitterAuthDriverController::PRE_SAVE_ENDPOINT, TwitterAuthDriverController::class . '@presave'],
    ],

    'yooessentials-auth-drivers' => [
        TwitterAuthDriver::class => __DIR__ . '/driver.json',
    ],
];

<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition;

return [
    'events' => [
        'customizer.init' => [
            Listener\LoadCustomizerData::class => ['@handle', 10],
        ],
    ],

    'loaders' => [
        'yooessentials-condition-rules' => new ConditionRuleLoader(),
    ],

    'services' => [
        ConditionManager::class => '',
    ],

    'yooessentials-bootstrap' => [
        __DIR__ . '/rules/Calendar/bootstrap.php',
        __DIR__ . '/rules/Datetime/bootstrap.php',
        __DIR__ . '/rules/Device/bootstrap.php',
        __DIR__ . '/rules/Dynamic/bootstrap.php',
        __DIR__ . '/rules/Geolocation/bootstrap.php',
        __DIR__ . '/rules/IpAddress/bootstrap.php',
        __DIR__ . '/rules/Url/bootstrap.php',
        __DIR__ . '/rules/Customizer/bootstrap.php',
    ],
];

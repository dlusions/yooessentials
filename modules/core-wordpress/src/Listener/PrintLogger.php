<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Wordpress\Listener;

use YOOtheme\Config;
use ZOOlanders\YOOessentials\Logger;

class PrintLogger
{
    public Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        if ($this->config->get('app.isCustomizer')) {
            echo sprintf('<script>window.$yooesslogs = %s</script>', json_encode(Logger::$loggers));
        }
    }
}

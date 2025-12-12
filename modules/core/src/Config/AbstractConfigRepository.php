<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Config;

use YOOtheme\Event;

abstract class AbstractConfigRepository
{
    public function save(ConfigInterface $config): void
    {
        $values = Event::emit('yooessentials.config.save|filter', $config->toArray());

        $this->persist($values);
    }

    abstract protected function persist(array $values);
}

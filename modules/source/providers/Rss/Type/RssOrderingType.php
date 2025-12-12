<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Rss\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\TypeInterface;
use ZOOlanders\YOOessentials\Source\Type\InMemoryOrderingType;

class RssOrderingType extends InMemoryOrderingType implements TypeInterface
{
    public const TYPE_LABEL = 'Rss Ordering';
    public const TYPE_NAME = 'RssOrdering';

    public function name(): string
    {
        return self::TYPE_NAME;
    }

    public function label(): string
    {
        return self::TYPE_LABEL;
    }
}

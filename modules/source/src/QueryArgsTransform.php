<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source;

use YOOtheme\Str;

class QueryArgsTransform
{
    /**
     * @var string
     */
    private $prefix;

    /**
     * @var array
     */
    private $args;

    public function __construct(string $prefix, array $args = ['filters', 'ordering'])
    {
        $this->prefix = $prefix;
        $this->args = $args;
    }

    /**
     * Render callback.
     *
     * @param object $node
     * @param array $params
     */
    public function __invoke($node, array $params = [])
    {
        if ($params['context'] !== 'render') {
            return;
        }

        // proces node query
        $queryName = $node->source->query->name ?? '';

        if (Str::startsWith($queryName, $this->prefix)) {
            $this->resolveArgs($node->source->query);
        }

        // process props query
        foreach ($node->source_extended->props ?? [] as $prop) {
            $queryName = $prop->query->name ?? '';

            if (Str::startsWith($queryName, $this->prefix)) {
                $this->resolveArgs($prop->query);
            }
        }

        return;
    }

    public function resolveArgs(object $query)
    {
        foreach ($this->args as $arg) {
            foreach ($query->arguments->{$arg} ?? [] as &$condition) {
                $metaProperties = array_filter(array_keys(get_object_vars($condition->props)), fn (string $property) => stripos($property, '_') === 0);
                foreach ($metaProperties as $property) {
                    unset($condition->props->{$property});
                }

                if (isset($condition->source_extended)) {
                    $condition->source = json_encode($condition->source_extended);
                    unset($condition->source_extended);
                }
            }
        }
    }
}

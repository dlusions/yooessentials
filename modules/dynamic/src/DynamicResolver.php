<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Builder\SourceResolver;

class DynamicResolver extends SourceResolver
{
    public const GLOBAL = '~global';

    private function globalQueries(): array
    {
        return $this->config->get('dynamic.queries', []);
    }

    public function resolveGlobalQueries(object $node): void
    {
        $this->resolveNodeGlobalQuery($node);
        $this->resolvePropsGlobalQuery($node);
    }

    public function resolveNodeGlobalQuery(object $node): void
    {
        $query = $node->source->query->name ?? '';

        if (Str::startsWith($query, self::GLOBAL)) {
            $node->source->query = self::resolveGlobalQuery($query, $this->globalQueries());
        }
    }

    public function resolvePropsGlobalQuery(object $node): void
    {
        $props = $node->source_extended->props ?? [];

        foreach ($props as $prop) {
            $query = $prop->query->name ?? '';

            if (!Str::startsWith($query, self::GLOBAL)) {
                continue;
            }

            $prop->query = self::resolveGlobalQuery($query, $this->globalQueries());
        }
    }

    protected static function resolveGlobalQuery(string $query, $queries = []): ?object
    {
        $id = str_replace(self::GLOBAL . ':', '', $query);
        $key = array_search($id, array_column($queries, 'id'));

        if (isset($queries[$key])) {
            return (object) ($queries[$key]['source']['query'] ?? []);
        }

        return null;
    }

    protected static function getGlobalQueryKey(string $id): string
    {
        return self::GLOBAL . ":$id)";
    }
}

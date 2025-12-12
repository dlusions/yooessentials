<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Dynamic;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Condition\ConditionRule;

class DynamicRule extends ConditionRule
{
    public function resolve($props, $node): bool
    {
        if (!isset($props->value, $props->condition)) {
            throw new \RuntimeException('Not Valid Evaluation Arguments');
        }

        $props->condition_value = $props->condition_value ?? '';

        if ($props->condition === '!') {
            return self::isEmpty($props->value);
        }

        if ($props->condition === '~=') {
            return self::doesInclude($props->value, $props->condition_value);
        }

        if ($props->condition === '=') {
            return self::equals($props->value, $props->condition_value);
        }

        if ($props->condition === '>') {
            return self::greaterThan($props->value, $props->condition_value);
        }

        if ($props->condition === '<') {
            return self::lessThan($props->value, $props->condition_value);
        }

        if ($props->condition === '^=') {
            return self::startsWith($props->value, $props->condition_value);
        }

        if ($props->condition === '$=') {
            return self::endsWith($props->value, $props->condition_value);
        }

        return false;
    }

    protected static function isEmpty($value): bool
    {
        return empty(is_string($value) ? trim($value) : $value);
    }

    protected static function doesInclude($value, $val): bool
    {
        if (is_array($value)) {
            return self::includes($value, (array) $val);
        }

        if (is_array($val)) {
            return $val = $val[0];
        }

        return str_contains(self::toString($value), self::toString($val));
    }

    protected static function equals($value, $val): bool
    {
        $valueDate = self::createDate($value);
        $valDate = self::createDate($val);

        if ($valueDate || $valDate) {
            if ($valueDate && $valDate) {
                return (int) $valueDate->format('U') === (int) $valDate->format('U');
            }

            return false;
        }

        $value = (array) $value;
        $val = (array) $val;

        return count($value) === count($val) && self::includes($value, $val);
    }

    protected static function greaterThan($value, $val): bool
    {
        $valueDate = self::createDate($value);
        $valDate = self::createDate($val);

        if ($valueDate || $valDate) {
            if ($valueDate && $valDate) {
                return (int) $valueDate->format('U') > (int) $valDate->format('U');
            }

            return false;
        }

        $value = (array) $value;
        $val = (array) $val;

        return $value > $val;
    }

    protected static function lessThan($value, $val): bool
    {
        $valueDate = self::createDate($value);
        $valDate = self::createDate($val);

        if ($valueDate || $valDate) {
            if ($valueDate && $valDate) {
                return (int) $valueDate->format('U') < (int) $valDate->format('U');
            }

            return false;
        }

        $value = (array) $value;
        $val = (array) $val;

        return $value < $val;
    }

    protected static function startsWith($value, $val): bool
    {
        $value = (array) $value;
        $val = (array) $val;

        return str_starts_with($value[0] ?? '', $val[0] ?? '');
    }

    protected static function endsWith($value, $val): bool
    {
        $value = (array) $value;
        $val = (array) $val;

        return str_ends_with($value[0] ?? '', $val[0] ?? '');
    }

    protected static function includes(array $value, array $val): bool
    {
        return count(array_diff($val, $value)) === 0;
    }

    protected static function toString($val)
    {
        if (is_scalar($val) || is_callable([$val, '__toString'])) {
            return (string) $val;
        }

        return '';
    }

    protected static function createDate($date): ?\DateTime
    {
        if (!is_string($date)) {
            return null;
        }

        try {
            $tz = new \DateTimeZone(app()->config->get('yooessentials.timezone') ?? 'UTC');

            return (new \DateTime($date))->setTimezone($tz);
        } catch (\Exception $e) {
            return null;
        }
    }
}

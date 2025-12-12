<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Database\Type;

use YOOtheme\Event;
use ZOOlanders\YOOessentials\Source\GraphQL\AbstractObjectType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;
use ZOOlanders\YOOessentials\Source\HasDynamicFields;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;
use ZOOlanders\YOOessentials\Source\Provider\Database\DatabaseSource;
use ZOOlanders\YOOessentials\Source\Provider\Database\Table\Relation;

class DatabaseTableType extends AbstractObjectType implements HasSourceInterface
{
    use HasDynamicFields;

    /** @var Relation|null */
    protected $relation;

    /** @var DatabaseSource */
    protected $source;

    protected $columns = [];

    public function __construct(SourceInterface $source, ?Relation $relation = null)
    {
        parent::__construct($source);

        $this->relation = $relation;
    }

    public function name(): string
    {
        $parts = ['database', $this->source->id(), $this->replaceTablePrefix($this->currentTable())];

        return implode('_', $parts);
    }

    public function label(): string
    {
        $label = parent::label();

        if ($this->isRelatedTable()) {
            $label = $this->relation()->name() ?: $label . ' - ' . $this->relation()->table();
        }

        return $label;
    }

    public function isRelatedTable(): bool
    {
        return (bool) $this->relation();
    }

    public function relation(): ?Relation
    {
        return $this->relation;
    }

    public function columns(): array
    {
        if ($this->columns) {
            return $this->columns;
        }

        try {
            $table = $this->currentTable();

            return $this->columns = $this->source->tableColumns($table);
        } catch (\Exception $e) {
            Event::emit('yooessentials.error', [
                'addon' => 'source',
                'provider' => 'database',
                'action' => 'db-columns',
                'table' => $table,
                'source' => "{$this->source->id()} - {$this->source->name()}",
                'error' => $e->getMessage()
            ]);

            return [];
        }
    }

    public function config(): array
    {
        $fields = [];

        foreach ($this->columns() as $field => $type) {
            if (!$field) {
                continue;
            }

            $field = self::encodeField($field);

            // map the single field
            $fields[$field] = [
                'type' => $this->source->manager()->convertSqlTypeToSchemaType($type),
                'metadata' => [
                    'label' => self::labelField($field),
                    'filters' => $this->source->manager()->getSchemaFiltersFromSqlType($type),
                ],
            ];
        }

        if (!$this->isRelatedTable()) {
            foreach ($this->source->hasManyRelationMap() as $relationField => $relation) {
                $relatedType = $relation->relatedType();
                $relatedTypeName = $relatedType->name();

                // Add a new field with the related object
                $fields[$relationField] = [
                    'type' => ['listOf' => $relatedTypeName],
                    'metadata' => [
                        'label' => $relatedType->label(),
                    ],
                ];
            }

            // Add belongs to relation fields
            foreach ($this->source->belongsToRelationMap() as $relationField => $relation) {
                $relatedType = $relation->relatedType();
                $relatedTypeName = $relatedType->name();

                // Add a new field with the related object
                $fields[$relation->relationFieldName()] = [
                    'type' => $relatedTypeName,
                    'metadata' => [
                        'label' => $relatedType->label(),
                    ],
                ];
            }
        }

        return [
            'fields' => $fields,
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }

    public static function resolveRelation($row, $args)
    {
        $field = $args['fieldName'] ?? 'id';

        return $row[$field] ?? [];
    }

    private function replaceTablePrefix(string $table): string
    {
        return str_replace($this->source->db()->prefix, '', $table);
    }

    public function currentTable(): string
    {
        return $this->isRelatedTable() ? $this->relation()->table() : $this->source()->table();
    }
}

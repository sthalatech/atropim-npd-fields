<?php

declare(strict_types=1);

namespace NpdFields\SelectManagers;

use Pim\SelectManagers\Product as BaseProductSelectManager;

class Product extends BaseProductSelectManager
{
    protected function getWherePartForNpdStage(array $item, array $result = null): array
    {
        $values = $item['value'] ?? null;
        $values = is_array($values) ? array_values(array_filter($values, 'is_scalar')) : ($values === null ? [] : [$values]);
        $type = (string) ($item['type'] ?? 'equals');

        $expression = "(t1.data::jsonb #>> '{field,npdStage}')";
        $keyPrefix = 'npd_stage_' . bin2hex(random_bytes(4)) . '_';

        if (in_array($type, ['isEmpty', 'isNull'], true)) {
            $sql = $expression . ' IS NULL OR ' . $expression . " = ''";
        } elseif (in_array($type, ['isNotEmpty', 'isNotNull'], true)) {
            $sql = $expression . ' IS NOT NULL AND ' . $expression . " <> ''";
        } else {
            if ($values === []) {
                return ['sql' => '1=0', 'parameters' => []];
            }

            $parameters = [];
            $parts = [];
            $negative = in_array($type, ['notEquals', 'notIn'], true);

            foreach ($values as $index => $value) {
                $key = $keyPrefix . $index;
                $parameters[$key] = (string) $value;
                $parts[] = $expression . ' = :' . $key;
            }

            $sql = ($negative ? 'NOT (' : '(') . implode(' OR ', $parts) . ')';
        }

        return [
            'innerSql' => [
                'sql' => '(' . $sql . ')',
                'parameters' => $parameters ?? [],
            ],
        ];
    }
}

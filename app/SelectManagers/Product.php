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

        if ($values === []) {
            return ['sql' => '1=0', 'parameters' => []];
        }

        $expression = "(t1.data::jsonb #>> '{field,npdStage}')";
        $parameters = [];
        $parts = [];
        $negative = in_array($type, ['notEquals', 'notIn'], true);
        $keyPrefix = 'npd_stage_' . bin2hex(random_bytes(4)) . '_';

        foreach ($values as $index => $value) {
            $key = $keyPrefix . $index;
            $parameters[$key] = (string) $value;
            $parts[] = $expression . ' = :' . $key;
        }

        return [
            'innerSql' => [
                'sql' => ($negative ? 'NOT (' : '(') . implode(' OR ', $parts) . ')',
                'parameters' => $parameters,
            ],
        ];
    }
}

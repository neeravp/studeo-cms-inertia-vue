<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Enums\TimelineEmphasis;

/**
 * Pure payload normalizer and CSS percentage formatter for the 'timeline' widget.
 */
final class TimelineViewHelper
{
    /**
     * @return array{
     *     title: string,
     *     subtitle: string,
     *     first_column_label: string,
     *     columns: list<string>,
     *     rows: list<array{position: int, label: string, start_pct: float, length_pct: float, emphasis: string}>
     * }
     */
    public static function normalizePayload(mixed $payload): array
    {
        $data = is_array($payload) ? $payload : [];

        return [
            'title' => trim((string) ($data['title'] ?? '')),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'first_column_label' => self::resolveFirstColumnLabel($data['first_column_label'] ?? null),
            'columns' => self::normalizeColumns($data['columns'] ?? null),
            'rows' => self::normalizeRows($data['rows'] ?? null),
        ];
    }

    public static function formatPercent(mixed $value): string
    {
        $clamped = self::clampFloat($value, 0.0, 100.0);
        $formatted = number_format($clamped, 2, '.', '');
        $trimmed = rtrim(rtrim($formatted, '0'), '.');

        return ($trimmed === '' ? '0' : $trimmed).'%';
    }

    public static function clampLength(mixed $start, mixed $length): string
    {
        $startValue = self::clampFloat($start, 0.0, 100.0);
        $maxLength = max(0.0, 100.0 - $startValue);
        $clamped = self::clampFloat($length, 0.0, $maxLength);

        return self::formatPercent($clamped);
    }

    public static function emphasis(mixed $value): string
    {
        return $value === TimelineEmphasis::Critical->value
            ? TimelineEmphasis::Critical->value
            : TimelineEmphasis::Normal->value;
    }

    private static function resolveFirstColumnLabel(mixed $value): string
    {
        $label = is_string($value) ? trim($value) : '';

        return $label === '' ? 'Workstream' : $label;
    }

    /**
     * @return list<string>
     */
    private static function normalizeColumns(mixed $columns): array
    {
        if (! is_array($columns)) {
            return ['Phase 1', 'Phase 2', 'Phase 3', 'Phase 4'];
        }

        $trimmed = array_map(static fn (mixed $column): string => trim((string) $column), $columns);
        $normalized = array_values(array_filter($trimmed, static fn (string $column): bool => $column !== ''));

        return $normalized === [] ? ['Phase 1', 'Phase 2', 'Phase 3', 'Phase 4'] : $normalized;
    }

    /**
     * @return list<array{position: int, label: string, start_pct: float, length_pct: float, emphasis: string}>
     */
    private static function normalizeRows(mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $normalized = [];

        foreach (array_values($rows) as $index => $row) {
            $normalized[] = self::normalizeRow((int) $index, is_array($row) ? $row : []);
        }

        return $normalized;
    }

    /**
     * @param  array<mixed, mixed>  $row
     * @return array{position: int, label: string, start_pct: float, length_pct: float, emphasis: string}
     */
    private static function normalizeRow(int $index, array $row): array
    {
        $start = self::clampFloat($row['start_pct'] ?? 0, 0.0, 100.0);
        $length = self::clampFloat($row['length_pct'] ?? 0, 0.0, max(0.0, 100.0 - $start));

        return [
            'position' => is_numeric($row['position'] ?? null) ? (int) $row['position'] : $index,
            'label' => trim((string) ($row['label'] ?? '')),
            'start_pct' => $start,
            'length_pct' => $length,
            'emphasis' => self::emphasis($row['emphasis'] ?? null),
        ];
    }

    private static function clampFloat(mixed $value, float $min, float $max): float
    {
        if (! is_numeric($value)) {
            return $min;
        }

        return round(max($min, min($max, (float) $value)), 2);
    }
}

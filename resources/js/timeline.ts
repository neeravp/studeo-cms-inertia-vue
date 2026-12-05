import type { CmsTimelineEmphasis, CmsTimelinePayload, CmsTimelineRow } from './types';

function clampFloat(value: unknown, min: number, max: number): number {
    const parsed = typeof value === 'number' ? value : Number(value);

    if (! Number.isFinite(parsed)) {
        return min;
    }

    return Math.round(Math.max(min, Math.min(max, parsed)) * 100) / 100;
}

export function normalizeEmphasis(value: unknown): CmsTimelineEmphasis {
    return value === 'critical' ? 'critical' : 'normal';
}

export function formatPercent(value: unknown): string {
    const clamped = clampFloat(value, 0, 100);

    return `${Number(clamped.toFixed(2))}%`;
}

export function clampLength(start: unknown, length: unknown): string {
    const startValue = clampFloat(start, 0, 100);
    const maxLength = Math.max(0, 100 - startValue);

    return formatPercent(clampFloat(length, 0, maxLength));
}

function normalizeColumns(columns: unknown): string[] {
    if (! Array.isArray(columns)) {
        return ['Phase 1', 'Phase 2', 'Phase 3', 'Phase 4'];
    }

    const trimmed = columns
        .map((column) => (typeof column === 'string' ? column.trim() : String(column ?? '').trim()))
        .filter((column) => column !== '');

    return trimmed.length > 0 ? trimmed : ['Phase 1', 'Phase 2', 'Phase 3', 'Phase 4'];
}

function normalizeRow(index: number, raw: unknown): CmsTimelineRow {
    const row = (raw !== null && typeof raw === 'object' ? raw : {}) as Record<string, unknown>;
    const start = clampFloat(row.start_pct ?? 0, 0, 100);
    const length = clampFloat(row.length_pct ?? 0, 0, Math.max(0, 100 - start));
    const position = typeof row.position === 'number' && Number.isFinite(row.position)
        ? Math.trunc(row.position)
        : index;

    return {
        position,
        label: typeof row.label === 'string' ? row.label.trim() : String(row.label ?? '').trim(),
        start_pct: start,
        length_pct: length,
        emphasis: normalizeEmphasis(row.emphasis),
    };
}

export function normalizeTimelinePayload(payload: unknown): CmsTimelinePayload {
    const data = (payload !== null && typeof payload === 'object' ? payload : {}) as Record<string, unknown>;
    const rawFirstLabel = typeof data.first_column_label === 'string' ? data.first_column_label.trim() : '';

    return {
        title: typeof data.title === 'string' ? data.title.trim() : '',
        subtitle: typeof data.subtitle === 'string' ? data.subtitle.trim() : '',
        first_column_label: rawFirstLabel === '' ? 'Workstream' : rawFirstLabel,
        columns: normalizeColumns(data.columns),
        rows: Array.isArray(data.rows) ? data.rows.map((row, index) => normalizeRow(index, row)) : [],
    };
}

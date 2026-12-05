<script setup lang="ts">
import { StudeoButton, StudeoInput, StudeoSelect } from '@studeo/vue-ui';
import { computed } from 'vue';

import { normalizeEmphasis, normalizeTimelinePayload } from '../timeline';
import type { CmsTimelinePayload, CmsTimelineRow } from '../types';

const props = defineProps<{
    modelValue: Record<string, unknown>;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: Record<string, unknown>];
}>();

const state = computed<CmsTimelinePayload>(() => normalizeTimelinePayload(props.modelValue));
const emphasisOptions = [
    { value: 'normal', label: 'Normal' },
    { value: 'critical', label: 'Critical' },
];

function emitNext(next: CmsTimelinePayload): void {
    emit('update:modelValue', {
        title: next.title,
        subtitle: next.subtitle,
        first_column_label: next.first_column_label,
        columns: [...next.columns],
        rows: next.rows.map((row, index) => ({
            position: index,
            label: row.label,
            start_pct: row.start_pct,
            length_pct: row.length_pct,
            emphasis: row.emphasis,
        })),
    });
}

function updateHeaderField(field: 'title' | 'subtitle' | 'first_column_label', value: string): void {
    emitNext({
        ...state.value,
        [field]: value,
    });
}

function updateColumn(index: number, value: string): void {
    const columns = [...state.value.columns];
    columns[index] = value;
    emitNext({ ...state.value, columns });
}

function addColumn(): void {
    const columns = [...state.value.columns, `Phase ${state.value.columns.length + 1}`];
    emitNext({ ...state.value, columns });
}

function removeColumn(index: number): void {
    if (state.value.columns.length <= 1) {
        return;
    }

    const columns = state.value.columns.filter((_, colIndex) => colIndex !== index);
    emitNext({ ...state.value, columns });
}

function updateRow(index: number, patch: Partial<CmsTimelineRow>): void {
    const rows = state.value.rows.map((row, rowIndex) => {
        if (rowIndex !== index) {
            return row;
        }

        const start = patch.start_pct ?? row.start_pct;
        const clampedStart = Number.isFinite(start) ? Math.max(0, Math.min(100, start)) : 0;
        const rawLength = patch.length_pct ?? row.length_pct;
        const clampedLength = Number.isFinite(rawLength) ? Math.max(0, Math.min(100 - clampedStart, rawLength)) : 0;

        return {
            ...row,
            ...patch,
            start_pct: clampedStart,
            length_pct: clampedLength,
            emphasis: normalizeEmphasis(patch.emphasis ?? row.emphasis),
        };
    });

    emitNext({ ...state.value, rows });
}

function addRow(): void {
    const rows: CmsTimelineRow[] = [
        ...state.value.rows,
        {
            position: state.value.rows.length,
            label: `Milestone ${state.value.rows.length + 1}`,
            start_pct: 0,
            length_pct: 25,
            emphasis: 'normal',
        },
    ];
    emitNext({ ...state.value, rows });
}

function removeRow(index: number): void {
    const rows = state.value.rows.filter((_, rowIndex) => rowIndex !== index);
    emitNext({ ...state.value, rows });
}

function moveRow(index: number, direction: -1 | 1): void {
    const target = index + direction;

    if (target < 0 || target >= state.value.rows.length) {
        return;
    }

    const rows = [...state.value.rows];
    const [moved] = rows.splice(index, 1);
    rows.splice(target, 0, moved);
    emitNext({ ...state.value, rows });
}
</script>

<template>
    <div
        data-cms-timeline-editor
        class="space-y-4"
    >
        <StudeoInput
            label="Title"
            data-cms-timeline-editor-title
            :model-value="state.title"
            @update:model-value="updateHeaderField('title', $event)"
        />

        <StudeoInput
            label="Subtitle"
            data-cms-timeline-editor-subtitle
            :model-value="state.subtitle"
            @update:model-value="updateHeaderField('subtitle', $event)"
        />

        <StudeoInput
            label="First column label"
            data-cms-timeline-editor-first-column
            :model-value="state.first_column_label"
            @update:model-value="updateHeaderField('first_column_label', $event)"
        />

        <div class="space-y-2 border-t border-(color:--studeo-color-border) pt-3">
            <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-medium text-(color:--studeo-color-text)">Columns</span>
                <StudeoButton
                    size="sm"
                    variant="secondary"
                    data-cms-timeline-add-column
                    @click="addColumn"
                >
                    Add column
                </StudeoButton>
            </div>
            <div
                v-for="(column, colIndex) in state.columns"
                :key="colIndex"
                class="flex items-end gap-2"
            >
                <div class="flex-1">
                    <StudeoInput
                        :label="`Column ${colIndex + 1}`"
                        :data-cms-timeline-column-input="String(colIndex)"
                        :model-value="column"
                        @update:model-value="updateColumn(colIndex, $event)"
                    />
                </div>
                <StudeoButton
                    size="sm"
                    variant="ghost"
                    :disabled="state.columns.length <= 1"
                    :data-cms-timeline-remove-column="String(colIndex)"
                    @click="removeColumn(colIndex)"
                >
                    Remove
                </StudeoButton>
            </div>
        </div>

        <div class="space-y-3 border-t border-(color:--studeo-color-border) pt-3">
            <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-medium text-(color:--studeo-color-text)">Rows</span>
                <StudeoButton
                    size="sm"
                    variant="secondary"
                    data-cms-timeline-add-row
                    @click="addRow"
                >
                    Add row
                </StudeoButton>
            </div>

            <div
                v-for="(row, rowIndex) in state.rows"
                :key="rowIndex"
                :data-cms-timeline-editor-row="String(rowIndex)"
                class="space-y-2 rounded-(--studeo-radius-control) border border-(color:--studeo-color-border) p-3"
            >
                <StudeoInput
                    label="Row label"
                    :data-cms-timeline-row-label="String(rowIndex)"
                    :model-value="row.label"
                    @update:model-value="updateRow(rowIndex, { label: $event })"
                />

                <div class="grid grid-cols-3 gap-2">
                    <StudeoInput
                        type="number"
                        label="Start %"
                        :data-cms-timeline-row-start="String(rowIndex)"
                        :model-value="String(row.start_pct)"
                        @update:model-value="updateRow(rowIndex, { start_pct: Number($event) })"
                    />
                    <StudeoInput
                        type="number"
                        label="Length %"
                        :data-cms-timeline-row-length="String(rowIndex)"
                        :model-value="String(row.length_pct)"
                        @update:model-value="updateRow(rowIndex, { length_pct: Number($event) })"
                    />
                    <StudeoSelect
                        label="Emphasis"
                        :data-cms-timeline-row-emphasis="String(rowIndex)"
                        :model-value="row.emphasis"
                        :options="emphasisOptions"
                        @update:model-value="updateRow(rowIndex, { emphasis: normalizeEmphasis($event) })"
                    />
                </div>

                <div class="flex items-center justify-end gap-2">
                    <StudeoButton
                        size="sm"
                        variant="ghost"
                        :disabled="rowIndex === 0"
                        :data-cms-timeline-row-up="String(rowIndex)"
                        @click="moveRow(rowIndex, -1)"
                    >
                        Up
                    </StudeoButton>
                    <StudeoButton
                        size="sm"
                        variant="ghost"
                        :disabled="rowIndex === state.rows.length - 1"
                        :data-cms-timeline-row-down="String(rowIndex)"
                        @click="moveRow(rowIndex, 1)"
                    >
                        Down
                    </StudeoButton>
                    <StudeoButton
                        size="sm"
                        variant="danger"
                        :data-cms-timeline-row-remove="String(rowIndex)"
                        @click="removeRow(rowIndex)"
                    >
                        Remove
                    </StudeoButton>
                </div>
            </div>
        </div>
    </div>
</template>

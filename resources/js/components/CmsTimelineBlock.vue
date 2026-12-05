<script setup lang="ts">
import { computed } from 'vue';

import { clampLength, formatPercent, normalizeTimelinePayload } from '../timeline';

const props = defineProps<{
    payload?: Record<string, unknown> | null;
    block?: Record<string, unknown> | null;
}>();

const timeline = computed(() => normalizeTimelinePayload(props.payload ?? props.block?.payload ?? null));
</script>

<template>
    <section
        data-cms-timeline
        class="studeo-cms-timeline"
    >
        <header
            v-if="timeline.title !== '' || timeline.subtitle !== ''"
            class="studeo-cms-timeline-header space-y-1"
        >
            <h3
                v-if="timeline.title !== ''"
                data-cms-timeline-title
                class="text-base font-semibold"
            >
                {{ timeline.title }}
            </h3>
            <p
                v-if="timeline.subtitle !== ''"
                data-cms-timeline-subtitle
                class="text-sm text-(color:--studeo-color-text-muted)"
            >
                {{ timeline.subtitle }}
            </p>
        </header>

        <div class="overflow-x-auto">
            <table class="studeo-cms-timeline-grid">
                <thead>
                    <tr>
                        <th scope="col">
                            {{ timeline.first_column_label }}
                        </th>
                        <th
                            v-for="(column, colIndex) in timeline.columns"
                            :key="colIndex"
                            scope="col"
                        >
                            {{ column }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="timeline.rows.length === 0">
                        <td
                            :colspan="timeline.columns.length + 1"
                            class="text-sm text-(color:--studeo-color-text-muted)"
                        >
                            No timeline rows configured.
                        </td>
                    </tr>
                    <tr
                        v-for="(row, rowIndex) in timeline.rows"
                        :key="rowIndex"
                        :data-cms-timeline-row="rowIndex"
                    >
                        <th
                            scope="row"
                            class="font-medium"
                        >
                            {{ row.label }}
                        </th>
                        <td :colspan="timeline.columns.length">
                            <div class="studeo-cms-timeline-track">
                                <div
                                    class="studeo-cms-timeline-bar"
                                    role="progressbar"
                                    :aria-label="row.label || `Timeline item ${rowIndex + 1}`"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    :aria-valuenow="Math.round(row.length_pct)"
                                    :data-cms-timeline-emphasis="row.emphasis"
                                    :style="{
                                        '--start': formatPercent(row.start_pct),
                                        '--length': clampLength(row.start_pct, row.length_pct),
                                    }"
                                />
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>

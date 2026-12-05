<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    StudeoBadge,
    StudeoCard,
    StudeoHeading,
    StudeoTable,
    StudeoTableCell,
    StudeoTableColumn,
    StudeoTableRow,
} from '@studeo/vue-ui';

import CmsTimelineBlock from '../../components/CmsTimelineBlock.vue';
import type { CmsTimelinePayload } from '../../types';

defineProps<{
    timelinePayload: CmsTimelinePayload;
    pagesFixture: Array<Record<string, unknown>>;
    fragmentsFixture: Array<Record<string, unknown>>;
    redirectsFixture: Array<Record<string, unknown>>;
    menusFixture: Array<Record<string, unknown>>;
    title: string;
    robots: string;
}>();
</script>

<template>
    <Head :title="title">
        <meta
            head-key="robots"
            name="robots"
            :content="robots"
        >
    </Head>

    <div
        data-cms-gallery
        class="studeo-cms-shell mx-auto max-w-6xl space-y-8 px-4 py-8"
    >
        <div class="space-y-2 border-b border-(color:--studeo-color-border) pb-4">
            <StudeoBadge variant="accent">
                local / testing gallery
            </StudeoBadge>
            <StudeoHeading
                level="1"
                size="lg"
            >
                {{ title }}
            </StudeoHeading>
        </div>

        <section class="space-y-3">
            <StudeoHeading
                level="2"
                size="md"
            >
                Timeline Widget Renderer
            </StudeoHeading>
            <CmsTimelineBlock :payload="timelinePayload as unknown as Record<string, unknown>" />
        </section>

        <section class="space-y-3">
            <StudeoHeading
                level="2"
                size="md"
            >
                Admin Contract Preview
            </StudeoHeading>
            <StudeoCard>
                <StudeoTable variant="striped">
                    <template #head>
                        <StudeoTableColumn>Title</StudeoTableColumn>
                        <StudeoTableColumn>Path</StudeoTableColumn>
                        <StudeoTableColumn>Status</StudeoTableColumn>
                    </template>
                    <StudeoTableRow
                        v-for="row in pagesFixture"
                        :key="String(row.id)"
                    >
                        <StudeoTableCell>{{ row.title }}</StudeoTableCell>
                        <StudeoTableCell class="font-mono text-xs">
                            {{ row.uri_path }}
                        </StudeoTableCell>
                        <StudeoTableCell>{{ row.status }}</StudeoTableCell>
                    </StudeoTableRow>
                </StudeoTable>
            </StudeoCard>
        </section>
    </div>
</template>

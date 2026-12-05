<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CONTENT_RENDERERS_KEY, ContentDocument, useContentRenderers } from '@studeo/content-inertia-vue';
import { StudeoAlert, StudeoBadge, StudeoCard, StudeoHeading } from '@studeo/vue-ui';
import { provide } from 'vue';

import CmsAdminLayout from '../../components/CmsAdminLayout.vue';
import CmsTimelineBlock from '../../components/CmsTimelineBlock.vue';
import CmsTimelineEditor from '../../components/CmsTimelineEditor.vue';
import type { CmsEditorProps, CmsSeoPreview, CmsShellProps } from '../../types';

defineProps<{
    page: Record<string, unknown>;
    pageTitle: string;
    pageUriPath: string;
    pageStatus: string;
    seoPreview: CmsSeoPreview | null;
    contentAuthorized: boolean;
    editor: CmsEditorProps | null;
    backUrl: string;
    shell: CmsShellProps;
    title: string;
    robots: string;
}>();

const existingRenderers = useContentRenderers();

provide(CONTENT_RENDERERS_KEY, {
    ...existingRenderers,
    blocks: {
        timeline: CmsTimelineBlock,
        ...existingRenderers.blocks,
    },
    blockEditors: {
        timeline: CmsTimelineEditor,
        ...existingRenderers.blockEditors,
    },
});
</script>

<template>
    <Head :title="title">
        <meta
            head-key="robots"
            name="robots"
            :content="robots"
        >
    </Head>

    <CmsAdminLayout :shell="shell">
        <div
            data-cms-page-visual-editor
            class="space-y-6"
        >
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <StudeoHeading
                        level="1"
                        size="lg"
                    >
                        {{ pageTitle }}
                    </StudeoHeading>
                    <div class="flex items-center gap-2 text-sm text-(color:--studeo-color-text-muted)">
                        <span class="font-mono">{{ pageUriPath }}</span>
                        <StudeoBadge :variant="pageStatus === 'published' ? 'success' : 'neutral'">
                            {{ pageStatus }}
                        </StudeoBadge>
                    </div>
                </div>
                <Link
                    :href="backUrl"
                    data-cms-back-to-pages
                    class="inline-flex h-9 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-3 text-sm font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
                >
                    Back to pages
                </Link>
            </div>

            <StudeoCard
                v-if="seoPreview !== null"
                data-cms-page-seo-summary
            >
                <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                    <div>
                        <span class="font-medium">Canonical:</span>
                        <span class="ml-1 font-mono">{{ seoPreview.canonical_url }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <StudeoBadge :variant="seoPreview.is_public ? 'success' : 'warning'">
                            {{ seoPreview.robots }}
                        </StudeoBadge>
                        <StudeoBadge
                            v-if="seoPreview.has_json_ld"
                            variant="accent"
                        >
                            JSON-LD active
                        </StudeoBadge>
                    </div>
                </div>
            </StudeoCard>

            <StudeoAlert
                v-if="!contentAuthorized || editor === null"
                variant="danger"
                data-cms-content-unauthorized
            >
                You are not authorized to view or edit the content document for this page.
            </StudeoAlert>

            <ContentDocument
                v-else
                :document="editor.document"
                :editable="editor.editable"
                :has-draft="Boolean(editor.has_draft)"
                :has-published="Boolean(editor.has_published)"
                :section-policies="editor.section_policies"
                :editable-fields="editor.editable_fields"
                :abilities="editor.abilities"
                :endpoints="editor.endpoints"
                :presets="editor.presets"
                :block-types="editor.block_types"
                :embeds-enabled="Boolean(editor.embeds_enabled)"
                :hide-empty-article-controls="Boolean(editor.hide_empty_article_controls)"
                :hide-empty-section-controls="Boolean(editor.hide_empty_section_controls)"
                :upload-max-kb="editor.upload_max_kb"
                :list-max-depth="editor.list_max_depth"
                class="space-y-8"
            />
        </div>
    </CmsAdminLayout>
</template>

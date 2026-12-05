<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    StudeoAlert,
    StudeoBadge,
    StudeoButton,
    StudeoCard,
    StudeoCheckbox,
    StudeoField,
    StudeoHeading,
    StudeoInput,
    StudeoSelect,
    StudeoTable,
    StudeoTableCell,
    StudeoTableColumn,
    StudeoTableRow,
    StudeoTextarea,
} from '@studeo/vue-ui';
import { computed, ref } from 'vue';

import CmsAdminLayout from '../../components/CmsAdminLayout.vue';
import type { CmsPageRow, CmsSelectOption, CmsSeoPreview, CmsShellProps } from '../../types';

const props = defineProps<{
    rows: CmsPageRow[];
    parentOptions: CmsSelectOption[];
    blueprintOptions: CmsSelectOption[];
    statusOptions: CmsSelectOption[];
    visibilityOptions: CmsSelectOption[];
    statusFilter: string;
    selectedSeoPreview: CmsSeoPreview | null;
    shell: CmsShellProps;
    title: string;
    robots: string;
}>();

const showForm = ref(false);
const editingPageId = ref<number | null>(null);
const confirmDeleteId = ref<number | null>(null);
const seoPreview = ref<CmsSeoPreview | null>(props.selectedSeoPreview);
const filterValue = ref(props.statusFilter);

const form = useForm({
    title: '',
    slug: '',
    parent_id: '',
    is_home: false,
    subtitle: '',
    template: '',
    blueprint_key: '',
    status: 'draft',
    visibility: 'public',
    access_policy_key: '',
    unauthorized_redirect: '',
    is_in_sitemap: true,
    published_at: '',
    unpublished_at: '',
    seo_title: '',
    seo_description: '',
    seo_robots: '',
    og_image_url: '',
    og_image_alt: '',
});

const statusFilterOptions = computed(() => [
    { value: '', label: 'All statuses' },
    ...props.statusOptions,
]);

const parentSelectOptions = computed(() => [
    { value: '', label: 'Top level (no parent)' },
    ...props.parentOptions.filter((option) => option.value !== String(editingPageId.value ?? '')),
]);

const blueprintSelectOptions = computed(() => [
    { value: '', label: 'None' },
    ...props.blueprintOptions,
]);

const structuralLocked = computed(() => editingPageId.value !== null && props.shell.structureFrozen);

function applyFilter(nextStatus: string): void {
    filterValue.value = nextStatus;
    router.get(props.shell.routes.pagesIndex, nextStatus === '' ? {} : { status: nextStatus }, {
        preserveState: true,
        preserveScroll: true,
    });
}

function openCreate(): void {
    if (! props.shell.capabilities.canCreatePage) {
        return;
    }

    editingPageId.value = null;
    form.reset();
    form.clearErrors();
    form.status = 'draft';
    form.visibility = 'public';
    form.is_in_sitemap = true;
    showForm.value = true;
}

function openEdit(row: CmsPageRow): void {
    editingPageId.value = row.id;
    form.clearErrors();
    form.title = row.title;
    form.slug = row.slug;
    form.parent_id = row.parent_id === null ? '' : String(row.parent_id);
    form.is_home = row.is_home;
    form.subtitle = row.subtitle;
    form.template = row.template;
    form.blueprint_key = row.blueprint_key;
    form.status = row.status;
    form.visibility = row.visibility;
    form.access_policy_key = row.access_policy_key;
    form.unauthorized_redirect = row.unauthorized_redirect;
    form.is_in_sitemap = row.is_in_sitemap;
    form.published_at = row.published_at;
    form.unpublished_at = row.unpublished_at;
    form.seo_title = row.seo_title;
    form.seo_description = row.seo_description;
    form.seo_robots = row.seo_robots;
    form.og_image_url = row.og_image_url;
    form.og_image_alt = row.og_image_alt;
    showForm.value = true;
}

function savePage(): void {
    const onSuccess = () => {
        showForm.value = false;
    };

    if (editingPageId.value === null) {
        form.post(props.shell.routes.pagesStore, { preserveScroll: true, onSuccess });

        return;
    }

    form.patch(`${props.shell.routes.pagesIndex}/${editingPageId.value}`, { preserveScroll: true, onSuccess });
}

function postRowAction(pageId: number, action: string): void {
    router.post(`${props.shell.routes.pagesIndex}/${pageId}/${action}`, {}, { preserveScroll: true });
}

function deletePage(pageId: number): void {
    router.delete(`${props.shell.routes.pagesIndex}/${pageId}`, {
        preserveScroll: true,
        onSuccess: () => {
            confirmDeleteId.value = null;
        },
    });
}

async function loadSeoPreview(pageId: number): Promise<void> {
    const response = await fetch(`${props.shell.routes.pagesIndex}/${pageId}/seo-preview`, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });

    if (! response.ok) {
        return;
    }

    const body = (await response.json()) as { seoPreview: CmsSeoPreview };
    seoPreview.value = body.seoPreview;
}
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
        <div class="flex flex-wrap items-center justify-between gap-4">
            <StudeoHeading
                level="1"
                size="lg"
            >
                Pages
            </StudeoHeading>
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-48">
                    <StudeoSelect
                        :model-value="filterValue"
                        :options="statusFilterOptions"
                        data-cms-pages-status-filter
                        @update:model-value="applyFilter"
                    />
                </div>
                <StudeoButton
                    v-if="shell.capabilities.canCreatePage"
                    variant="primary"
                    data-cms-pages-create
                    @click="openCreate"
                >
                    New page
                </StudeoButton>
            </div>
        </div>

        <StudeoAlert
            v-if="shell.structureFrozen"
            variant="warning"
            data-cms-structure-frozen-notice
        >
            CMS structure is frozen. Creating or deleting pages and editing structural metadata are disabled; sibling page reordering, copy editing, publishing, and SEO metadata remain enabled.
        </StudeoAlert>

        <StudeoCard
            v-if="showForm"
            data-cms-page-form
        >
            <form
                class="space-y-4"
                @submit.prevent="savePage"
            >
                <StudeoHeading
                    level="2"
                    size="md"
                >
                    {{ editingPageId === null ? 'Create page' : 'Edit page' }}
                </StudeoHeading>

                <div class="grid gap-4 md:grid-cols-2">
                    <StudeoInput
                        v-model="form.title"
                        label="Title"
                        data-cms-page-title-input
                        :error="form.errors.title"
                    />
                    <StudeoInput
                        v-model="form.slug"
                        label="Slug"
                        data-cms-page-slug-input
                        :disabled="structuralLocked"
                        :error="form.errors.slug"
                    />
                    <StudeoSelect
                        v-model="form.parent_id"
                        label="Parent page"
                        data-cms-page-parent-select
                        :options="parentSelectOptions"
                        :disabled="structuralLocked"
                    />
                    <StudeoInput
                        v-model="form.template"
                        label="Template"
                        data-cms-page-template-input
                        :disabled="structuralLocked"
                    />
                    <StudeoSelect
                        v-model="form.blueprint_key"
                        label="Blueprint"
                        data-cms-page-blueprint-select
                        :options="blueprintSelectOptions"
                        :disabled="structuralLocked"
                    />
                    <StudeoSelect
                        v-model="form.status"
                        label="Status"
                        :options="statusOptions"
                    />
                    <StudeoSelect
                        v-model="form.visibility"
                        label="Visibility"
                        :options="visibilityOptions"
                    />
                    <StudeoInput
                        v-model="form.subtitle"
                        label="Subtitle"
                    />
                    <StudeoInput
                        v-model="form.access_policy_key"
                        label="Access policy key"
                    />
                    <StudeoInput
                        v-model="form.unauthorized_redirect"
                        label="Unauthorized redirect"
                    />
                    <StudeoField label="Published at">
                        <input
                            v-model="form.published_at"
                            type="datetime-local"
                            class="h-9 w-full rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) bg-(color:--studeo-color-field) px-3 text-sm text-(color:--studeo-color-text)"
                        >
                    </StudeoField>
                    <StudeoField label="Unpublished at">
                        <input
                            v-model="form.unpublished_at"
                            type="datetime-local"
                            class="h-9 w-full rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) bg-(color:--studeo-color-field) px-3 text-sm text-(color:--studeo-color-text)"
                        >
                    </StudeoField>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <StudeoCheckbox
                        v-model="form.is_home"
                        label="Home page"
                        data-cms-page-home-checkbox
                        :disabled="structuralLocked"
                    />
                    <StudeoCheckbox
                        v-model="form.is_in_sitemap"
                        label="Include in sitemap"
                    />
                </div>

                <div class="grid gap-4 border-t border-(color:--studeo-color-border) pt-4 md:grid-cols-2">
                    <StudeoInput
                        v-model="form.seo_title"
                        label="SEO title"
                        data-cms-page-seo-title-input
                    />
                    <StudeoInput
                        v-model="form.seo_robots"
                        label="SEO robots"
                    />
                    <StudeoTextarea
                        v-model="form.seo_description"
                        label="SEO description"
                        data-cms-page-seo-description-input
                    />
                    <div class="space-y-3">
                        <StudeoInput
                            v-model="form.og_image_url"
                            label="OG image URL"
                        />
                        <StudeoInput
                            v-model="form.og_image_alt"
                            label="OG image alt text"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <StudeoButton
                        variant="ghost"
                        @click="showForm = false"
                    >
                        Cancel
                    </StudeoButton>
                    <StudeoButton
                        type="submit"
                        variant="primary"
                        :loading="form.processing"
                        data-cms-page-save
                    >
                        Save page
                    </StudeoButton>
                </div>
            </form>
        </StudeoCard>

        <StudeoCard
            v-if="seoPreview !== null"
            data-cms-seo-preview
        >
            <div class="space-y-2 text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <StudeoHeading
                        level="2"
                        size="sm"
                    >
                        SEO preview
                    </StudeoHeading>
                    <div class="flex items-center gap-2">
                        <StudeoBadge :variant="seoPreview.is_public ? 'success' : 'warning'">
                            {{ seoPreview.robots }}
                        </StudeoBadge>
                        <StudeoBadge
                            v-if="seoPreview.has_json_ld"
                            variant="accent"
                        >
                            JSON-LD
                        </StudeoBadge>
                    </div>
                </div>
                <p class="font-medium">
                    {{ seoPreview.title }}
                </p>
                <p class="text-(color:--studeo-color-text-muted)">
                    {{ seoPreview.description }}
                </p>
                <p class="font-mono text-xs text-(color:--studeo-color-text-muted)">
                    {{ seoPreview.canonical_url }}
                </p>
            </div>
        </StudeoCard>

        <StudeoTable variant="striped">
            <template #head>
                <StudeoTableColumn>Title</StudeoTableColumn>
                <StudeoTableColumn>Path</StudeoTableColumn>
                <StudeoTableColumn>Status</StudeoTableColumn>
                <StudeoTableColumn>Visibility</StudeoTableColumn>
                <StudeoTableColumn>Actions</StudeoTableColumn>
            </template>

            <template
                v-if="rows.length === 0"
                #empty
            >
                No pages found.
            </template>

            <StudeoTableRow
                v-for="row in rows"
                :key="row.id"
                :data-cms-page-row="String(row.id)"
            >
                <StudeoTableCell>
                    <span :style="{ paddingInlineStart: `${row.depth * 1.25}rem` }">
                        <span
                            v-if="row.depth > 0"
                            class="mr-1 text-(color:--studeo-color-text-muted)"
                        >└</span>
                        {{ row.title }}
                    </span>
                    <StudeoBadge
                        v-if="row.is_home"
                        variant="accent"
                        size="sm"
                        class="ml-2"
                    >
                        Home
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell class="font-mono text-xs">
                    {{ row.uri_path }}
                </StudeoTableCell>
                <StudeoTableCell>
                    <StudeoBadge :variant="row.status === 'published' ? 'success' : 'neutral'">
                        {{ row.status }}
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell>
                    {{ row.visibility }}
                </StudeoTableCell>
                <StudeoTableCell>
                    <div class="flex flex-wrap items-center gap-1">
                        <template v-if="shell.capabilities.canUpdatePage">
                            <StudeoButton
                                size="sm"
                                variant="ghost"
                                :disabled="!row.can_move_up"
                                :data-cms-page-move-up="String(row.id)"
                                @click="postRowAction(row.id, 'move-up')"
                            >
                                Up
                            </StudeoButton>
                            <StudeoButton
                                size="sm"
                                variant="ghost"
                                :disabled="!row.can_move_down"
                                :data-cms-page-move-down="String(row.id)"
                                @click="postRowAction(row.id, 'move-down')"
                            >
                                Down
                            </StudeoButton>
                            <StudeoButton
                                size="sm"
                                variant="secondary"
                                :data-cms-page-edit="String(row.id)"
                                @click="openEdit(row)"
                            >
                                Edit
                            </StudeoButton>
                            <Link
                                :href="`${shell.routes.pagesIndex}/${row.id}/edit`"
                                :data-cms-page-visual-edit="String(row.id)"
                                class="inline-flex h-7 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-2 text-xs font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
                            >
                                Visual edit
                            </Link>
                        </template>
                        <StudeoButton
                            size="sm"
                            variant="ghost"
                            :data-cms-page-seo="String(row.id)"
                            @click="loadSeoPreview(row.id)"
                        >
                            SEO
                        </StudeoButton>
                        <template v-if="shell.capabilities.canPublishPage">
                            <StudeoButton
                                v-if="row.status !== 'published'"
                                size="sm"
                                variant="secondary"
                                :data-cms-page-publish="String(row.id)"
                                @click="postRowAction(row.id, 'publish')"
                            >
                                Publish
                            </StudeoButton>
                            <StudeoButton
                                v-else
                                size="sm"
                                variant="secondary"
                                :data-cms-page-unpublish="String(row.id)"
                                @click="postRowAction(row.id, 'unpublish')"
                            >
                                Unpublish
                            </StudeoButton>
                        </template>
                        <template v-if="shell.capabilities.canDeletePage">
                            <StudeoButton
                                v-if="confirmDeleteId !== row.id"
                                size="sm"
                                variant="danger"
                                :data-cms-page-delete="String(row.id)"
                                @click="confirmDeleteId = row.id"
                            >
                                Delete
                            </StudeoButton>
                            <StudeoButton
                                v-else
                                size="sm"
                                variant="danger"
                                :data-cms-page-confirm-delete="String(row.id)"
                                @click="deletePage(row.id)"
                            >
                                Confirm
                            </StudeoButton>
                        </template>
                    </div>
                </StudeoTableCell>
            </StudeoTableRow>
        </StudeoTable>
    </CmsAdminLayout>
</template>

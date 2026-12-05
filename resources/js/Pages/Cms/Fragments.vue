<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    StudeoAlert,
    StudeoBadge,
    StudeoButton,
    StudeoCard,
    StudeoCheckbox,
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
import type { CmsFragmentRow, CmsSelectOption, CmsShellProps } from '../../types';

const props = defineProps<{
    rows: CmsFragmentRow[];
    blueprintOptions: CmsSelectOption[];
    shell: CmsShellProps;
    title: string;
    robots: string;
}>();

const showForm = ref(false);
const editingFragmentId = ref<number | null>(null);
const confirmDeleteId = ref<number | null>(null);

const form = useForm({
    key: '',
    name: '',
    description: '',
    blueprint_key: '',
    is_enabled: true,
});

const structuralLocked = computed(() => editingFragmentId.value !== null && props.shell.structureFrozen);
const blueprintSelectOptions = computed(() => [
    { value: '', label: 'None' },
    ...props.blueprintOptions,
]);

function openCreate(): void {
    if (! props.shell.capabilities.canCreateFragment) {
        return;
    }

    editingFragmentId.value = null;
    form.reset();
    form.clearErrors();
    form.is_enabled = true;
    showForm.value = true;
}

function openEdit(row: CmsFragmentRow): void {
    editingFragmentId.value = row.id;
    form.clearErrors();
    form.key = row.key;
    form.name = row.name;
    form.description = row.description;
    form.blueprint_key = row.blueprint_key;
    form.is_enabled = row.is_enabled;
    showForm.value = true;
}

function saveFragment(): void {
    const onSuccess = () => {
        showForm.value = false;
    };

    if (editingFragmentId.value === null) {
        form.post(props.shell.routes.fragmentsStore, { preserveScroll: true, onSuccess });

        return;
    }

    form.patch(`${props.shell.routes.fragmentsIndex}/${editingFragmentId.value}`, { preserveScroll: true, onSuccess });
}

function toggleFragment(fragmentId: number): void {
    router.post(`${props.shell.routes.fragmentsIndex}/${fragmentId}/toggle`, {}, { preserveScroll: true });
}

function deleteFragment(fragmentId: number): void {
    router.delete(`${props.shell.routes.fragmentsIndex}/${fragmentId}`, {
        preserveScroll: true,
        onSuccess: () => {
            confirmDeleteId.value = null;
        },
    });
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
                Fragments
            </StudeoHeading>
            <StudeoButton
                v-if="shell.capabilities.canCreateFragment"
                variant="primary"
                data-cms-fragments-create
                @click="openCreate"
            >
                New fragment
            </StudeoButton>
        </div>

        <StudeoAlert
            v-if="shell.structureFrozen"
            variant="warning"
            data-cms-structure-frozen-notice
        >
            CMS structure is frozen. Creating or deleting fragments and modifying fragment keys or blueprints are disabled; display metadata, toggles, and visual editing remain enabled.
        </StudeoAlert>

        <StudeoCard
            v-if="showForm"
            data-cms-fragment-form
        >
            <form
                class="space-y-4"
                @submit.prevent="saveFragment"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <StudeoInput
                        v-model="form.key"
                        label="Key"
                        data-cms-fragment-key-input
                        :disabled="structuralLocked"
                        :error="form.errors.key"
                    />
                    <StudeoInput
                        v-model="form.name"
                        label="Name"
                        data-cms-fragment-name-input
                        :error="form.errors.name"
                    />
                    <StudeoSelect
                        v-model="form.blueprint_key"
                        label="Blueprint"
                        data-cms-fragment-blueprint-select
                        :options="blueprintSelectOptions"
                        :disabled="structuralLocked"
                    />
                </div>

                <StudeoTextarea
                    v-model="form.description"
                    label="Description"
                    data-cms-fragment-description-input
                />

                <StudeoCheckbox
                    v-model="form.is_enabled"
                    label="Enabled"
                />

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
                        data-cms-fragment-save
                    >
                        Save fragment
                    </StudeoButton>
                </div>
            </form>
        </StudeoCard>

        <StudeoTable variant="striped">
            <template #head>
                <StudeoTableColumn>Key</StudeoTableColumn>
                <StudeoTableColumn>Name</StudeoTableColumn>
                <StudeoTableColumn>Blueprint</StudeoTableColumn>
                <StudeoTableColumn>Status</StudeoTableColumn>
                <StudeoTableColumn>Actions</StudeoTableColumn>
            </template>

            <template
                v-if="rows.length === 0"
                #empty
            >
                No fragments defined yet.
            </template>

            <StudeoTableRow
                v-for="row in rows"
                :key="row.id"
                :data-cms-fragment-row="String(row.id)"
            >
                <StudeoTableCell class="font-mono text-xs">
                    {{ row.key }}
                </StudeoTableCell>
                <StudeoTableCell>{{ row.name }}</StudeoTableCell>
                <StudeoTableCell class="font-mono text-xs">
                    {{ row.blueprint_key || '—' }}
                </StudeoTableCell>
                <StudeoTableCell>
                    <StudeoBadge :variant="row.is_enabled ? 'success' : 'neutral'">
                        {{ row.is_enabled ? 'enabled' : 'disabled' }}
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell>
                    <div class="flex flex-wrap items-center gap-1">
                        <template v-if="shell.capabilities.canUpdateFragment">
                            <StudeoButton
                                size="sm"
                                variant="secondary"
                                :data-cms-fragment-edit="String(row.id)"
                                @click="openEdit(row)"
                            >
                                Edit
                            </StudeoButton>
                            <StudeoButton
                                size="sm"
                                variant="secondary"
                                :data-cms-fragment-toggle="String(row.id)"
                                @click="toggleFragment(row.id)"
                            >
                                {{ row.is_enabled ? 'Disable' : 'Enable' }}
                            </StudeoButton>
                            <Link
                                :href="`${shell.routes.fragmentsIndex}/${row.id}/edit`"
                                :data-cms-fragment-visual-edit="String(row.id)"
                                class="inline-flex h-7 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-2 text-xs font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
                            >
                                Visual edit
                            </Link>
                        </template>
                        <template v-if="shell.capabilities.canDeleteFragment">
                            <StudeoButton
                                v-if="confirmDeleteId !== row.id"
                                size="sm"
                                variant="danger"
                                :data-cms-fragment-delete="String(row.id)"
                                @click="confirmDeleteId = row.id"
                            >
                                Delete
                            </StudeoButton>
                            <StudeoButton
                                v-else
                                size="sm"
                                variant="danger"
                                :data-cms-fragment-confirm-delete="String(row.id)"
                                @click="deleteFragment(row.id)"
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

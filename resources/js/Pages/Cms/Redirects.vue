<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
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
} from '@studeo/vue-ui';
import { ref } from 'vue';

import CmsAdminLayout from '../../components/CmsAdminLayout.vue';
import type { CmsRedirectRow, CmsShellProps } from '../../types';

const props = defineProps<{
    rows: CmsRedirectRow[];
    shell: CmsShellProps;
    title: string;
    robots: string;
}>();

const showForm = ref(false);
const editingRedirectId = ref<number | null>(null);
const confirmDeleteId = ref<number | null>(null);

const form = useForm({
    source_path: '',
    target_url: '',
    status_code: '301',
    is_active: true,
});

const statusCodeOptions = [
    { value: '301', label: '301 (Permanent)' },
    { value: '302', label: '302 (Temporary)' },
];

function openCreate(): void {
    if (! props.shell.capabilities.canManageRedirects) {
        return;
    }

    editingRedirectId.value = null;
    form.reset();
    form.clearErrors();
    form.status_code = '301';
    form.is_active = true;
    showForm.value = true;
}

function openEdit(row: CmsRedirectRow): void {
    editingRedirectId.value = row.id;
    form.clearErrors();
    form.source_path = row.source_path;
    form.target_url = row.target_url;
    form.status_code = String(row.status_code);
    form.is_active = row.is_active;
    showForm.value = true;
}

function saveRedirect(): void {
    const onSuccess = () => {
        showForm.value = false;
    };

    if (editingRedirectId.value === null) {
        form.post(props.shell.routes.redirectsStore, { preserveScroll: true, onSuccess });

        return;
    }

    form.patch(`${props.shell.routes.redirectsIndex}/${editingRedirectId.value}`, { preserveScroll: true, onSuccess });
}

function toggleRedirect(redirectId: number): void {
    router.post(`${props.shell.routes.redirectsIndex}/${redirectId}/toggle`, {}, { preserveScroll: true });
}

function deleteRedirect(redirectId: number): void {
    router.delete(`${props.shell.routes.redirectsIndex}/${redirectId}`, {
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
                Redirects
            </StudeoHeading>
            <StudeoButton
                v-if="shell.capabilities.canManageRedirects"
                variant="primary"
                data-cms-redirects-create
                @click="openCreate"
            >
                New redirect
            </StudeoButton>
        </div>

        <StudeoCard
            v-if="showForm"
            data-cms-redirect-form
        >
            <form
                class="space-y-4"
                @submit.prevent="saveRedirect"
            >
                <div class="grid gap-4 md:grid-cols-3">
                    <StudeoInput
                        v-model="form.source_path"
                        label="Source path"
                        data-cms-redirect-source-input
                        :error="form.errors.source_path"
                    />
                    <StudeoInput
                        v-model="form.target_url"
                        label="Target URL"
                        data-cms-redirect-target-input
                        :error="form.errors.target_url"
                    />
                    <StudeoSelect
                        v-model="form.status_code"
                        label="Status code"
                        data-cms-redirect-code-select
                        :options="statusCodeOptions"
                    />
                </div>

                <StudeoCheckbox
                    v-model="form.is_active"
                    label="Active"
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
                        data-cms-redirect-save
                    >
                        Save redirect
                    </StudeoButton>
                </div>
            </form>
        </StudeoCard>

        <StudeoTable variant="striped">
            <template #head>
                <StudeoTableColumn>Source</StudeoTableColumn>
                <StudeoTableColumn>Target</StudeoTableColumn>
                <StudeoTableColumn>Code</StudeoTableColumn>
                <StudeoTableColumn>Hits</StudeoTableColumn>
                <StudeoTableColumn>Status</StudeoTableColumn>
                <StudeoTableColumn>Actions</StudeoTableColumn>
            </template>

            <template
                v-if="rows.length === 0"
                #empty
            >
                No redirects configured.
            </template>

            <StudeoTableRow
                v-for="row in rows"
                :key="row.id"
                :data-cms-redirect-row="String(row.id)"
            >
                <StudeoTableCell class="font-mono text-xs">
                    /{{ row.source_path }}
                </StudeoTableCell>
                <StudeoTableCell class="font-mono text-xs">
                    {{ row.target_url }}
                </StudeoTableCell>
                <StudeoTableCell>{{ row.status_code }}</StudeoTableCell>
                <StudeoTableCell>{{ row.hits }}</StudeoTableCell>
                <StudeoTableCell>
                    <StudeoBadge :variant="row.is_active ? 'success' : 'neutral'">
                        {{ row.is_active ? 'active' : 'inactive' }}
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell>
                    <div
                        v-if="shell.capabilities.canManageRedirects"
                        class="flex flex-wrap items-center gap-1"
                    >
                        <StudeoButton
                            size="sm"
                            variant="secondary"
                            :data-cms-redirect-edit="String(row.id)"
                            @click="openEdit(row)"
                        >
                            Edit
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="secondary"
                            :data-cms-redirect-toggle="String(row.id)"
                            @click="toggleRedirect(row.id)"
                        >
                            {{ row.is_active ? 'Deactivate' : 'Activate' }}
                        </StudeoButton>
                        <StudeoButton
                            v-if="confirmDeleteId !== row.id"
                            size="sm"
                            variant="danger"
                            :data-cms-redirect-delete="String(row.id)"
                            @click="confirmDeleteId = row.id"
                        >
                            Delete
                        </StudeoButton>
                        <StudeoButton
                            v-else
                            size="sm"
                            variant="danger"
                            :data-cms-redirect-confirm-delete="String(row.id)"
                            @click="deleteRedirect(row.id)"
                        >
                            Confirm
                        </StudeoButton>
                    </div>
                </StudeoTableCell>
            </StudeoTableRow>
        </StudeoTable>
    </CmsAdminLayout>
</template>

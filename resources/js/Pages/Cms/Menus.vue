<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    StudeoAlert,
    StudeoBadge,
    StudeoButton,
    StudeoCard,
    StudeoCheckbox,
    StudeoHeading,
    StudeoInput,
    StudeoTable,
    StudeoTableCell,
    StudeoTableColumn,
    StudeoTableRow,
    StudeoTextarea,
} from '@studeo/vue-ui';
import { computed, ref } from 'vue';

import CmsAdminLayout from '../../components/CmsAdminLayout.vue';
import CmsMenuItemsPanel from '../../components/CmsMenuItemsPanel.vue';
import type { CmsMenuSummary, CmsMenuWorkspace, CmsSelectOption, CmsShellProps } from '../../types';

const props = defineProps<{
    menus: CmsMenuSummary[];
    selectedMenuId: number | null;
    workspace: CmsMenuWorkspace | null;
    targetOptions: CmsSelectOption[];
    destinationTypeOptions: CmsSelectOption[];
    shell: CmsShellProps;
    title: string;
    robots: string;
}>();

const showForm = ref(false);
const editingMenuId = ref<number | null>(null);
const confirmDeleteId = ref<number | null>(null);

const form = useForm({
    key: '',
    name: '',
    description: '',
    max_root_items: '',
    max_depth: '2',
    is_enabled: true,
});

const menusBaseUrl = computed(() => props.shell.routes.menusIndex ?? '/admin/cms/menus');
const structuralLocked = computed(() => editingMenuId.value !== null && props.shell.structureFrozen);

function selectMenu(menuId: number): void {
    router.get(menusBaseUrl.value, { menu: menuId }, { preserveState: true, preserveScroll: true });
}

function openCreate(): void {
    if (! props.shell.capabilities.canCreateMenu) {
        return;
    }

    editingMenuId.value = null;
    form.reset();
    form.clearErrors();
    form.max_depth = '2';
    form.is_enabled = true;
    showForm.value = true;
}

function openEdit(menu: CmsMenuSummary): void {
    editingMenuId.value = menu.id;
    form.clearErrors();
    form.key = menu.key;
    form.name = menu.name;
    form.description = menu.description;
    form.max_root_items = menu.max_root_items === null ? '' : String(menu.max_root_items);
    form.max_depth = String(menu.max_depth);
    form.is_enabled = menu.is_enabled;
    showForm.value = true;
}

function saveMenu(): void {
    const onSuccess = () => {
        showForm.value = false;
    };

    if (editingMenuId.value === null) {
        form.post(props.shell.routes.menusStore ?? menusBaseUrl.value, { preserveScroll: true, onSuccess });

        return;
    }

    form.patch(`${menusBaseUrl.value}/${editingMenuId.value}`, { preserveScroll: true, onSuccess });
}

function toggleMenu(menuId: number): void {
    router.post(`${menusBaseUrl.value}/${menuId}/toggle`, {}, { preserveScroll: true });
}

function deleteMenu(menuId: number): void {
    router.delete(`${menusBaseUrl.value}/${menuId}`, {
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
                Menus
            </StudeoHeading>
            <StudeoButton
                v-if="shell.capabilities.canCreateMenu"
                variant="primary"
                data-cms-menus-create
                @click="openCreate"
            >
                New menu
            </StudeoButton>
        </div>

        <StudeoAlert
            v-if="shell.structureFrozen"
            variant="warning"
            data-cms-structure-frozen-notice
        >
            CMS structure is frozen. Creating or deleting menu containers and modifying container keys or depth/root bounds are disabled; menu items remain editable within their configured bounds.
        </StudeoAlert>

        <StudeoCard
            v-if="showForm"
            data-cms-menu-form
        >
            <form
                class="space-y-4"
                @submit.prevent="saveMenu"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <StudeoInput
                        v-model="form.key"
                        label="Key"
                        data-cms-menu-key-input
                        :disabled="structuralLocked"
                        :error="form.errors.key"
                    />
                    <StudeoInput
                        v-model="form.name"
                        label="Name"
                        data-cms-menu-name-input
                        :error="form.errors.name"
                    />
                    <StudeoInput
                        v-model="form.max_root_items"
                        type="number"
                        label="Max root items"
                        data-cms-menu-max-root-input
                        :disabled="structuralLocked"
                    />
                    <StudeoInput
                        v-model="form.max_depth"
                        type="number"
                        label="Max depth"
                        data-cms-menu-max-depth-input
                        :disabled="structuralLocked"
                    />
                </div>

                <StudeoTextarea
                    v-model="form.description"
                    label="Description"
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
                        data-cms-menu-save
                    >
                        Save menu
                    </StudeoButton>
                </div>
            </form>
        </StudeoCard>

        <StudeoTable variant="striped">
            <template #head>
                <StudeoTableColumn>Key</StudeoTableColumn>
                <StudeoTableColumn>Name</StudeoTableColumn>
                <StudeoTableColumn>Bounds</StudeoTableColumn>
                <StudeoTableColumn>Status</StudeoTableColumn>
                <StudeoTableColumn>Actions</StudeoTableColumn>
            </template>

            <template
                v-if="menus.length === 0"
                #empty
            >
                No navigation menus created yet.
            </template>

            <StudeoTableRow
                v-for="menu in menus"
                :key="menu.id"
                :data-cms-menu-row="String(menu.id)"
            >
                <StudeoTableCell class="font-mono text-xs">
                    {{ menu.key }}
                </StudeoTableCell>
                <StudeoTableCell>{{ menu.name }}</StudeoTableCell>
                <StudeoTableCell class="text-xs text-(color:--studeo-color-text-muted)">
                    roots: {{ menu.root_item_count }}{{ menu.max_root_items !== null ? `/${menu.max_root_items}` : '' }}, depth ≤ {{ menu.max_depth }}
                </StudeoTableCell>
                <StudeoTableCell>
                    <StudeoBadge :variant="menu.is_enabled ? 'success' : 'neutral'">
                        {{ menu.is_enabled ? 'enabled' : 'disabled' }}
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell>
                    <div class="flex flex-wrap items-center gap-1">
                        <StudeoButton
                            size="sm"
                            :variant="selectedMenuId === menu.id ? 'primary' : 'secondary'"
                            :data-cms-menu-select="String(menu.id)"
                            @click="selectMenu(menu.id)"
                        >
                            Items ({{ menu.item_count }})
                        </StudeoButton>
                        <template v-if="shell.capabilities.canUpdateMenu">
                            <StudeoButton
                                size="sm"
                                variant="secondary"
                                :data-cms-menu-edit="String(menu.id)"
                                @click="openEdit(menu)"
                            >
                                Edit
                            </StudeoButton>
                            <StudeoButton
                                size="sm"
                                variant="secondary"
                                :data-cms-menu-toggle="String(menu.id)"
                                @click="toggleMenu(menu.id)"
                            >
                                {{ menu.is_enabled ? 'Disable' : 'Enable' }}
                            </StudeoButton>
                        </template>
                        <template v-if="shell.capabilities.canDeleteMenu">
                            <StudeoButton
                                v-if="confirmDeleteId !== menu.id"
                                size="sm"
                                variant="danger"
                                :data-cms-menu-delete="String(menu.id)"
                                @click="confirmDeleteId = menu.id"
                            >
                                Delete
                            </StudeoButton>
                            <StudeoButton
                                v-else
                                size="sm"
                                variant="danger"
                                :data-cms-menu-confirm-delete="String(menu.id)"
                                @click="deleteMenu(menu.id)"
                            >
                                Confirm
                            </StudeoButton>
                        </template>
                    </div>
                </StudeoTableCell>
            </StudeoTableRow>
        </StudeoTable>

        <CmsMenuItemsPanel
            v-if="workspace !== null"
            :workspace="workspace"
            :base-url="menusBaseUrl"
            :can-update="shell.capabilities.canUpdateMenu"
            :target-options="targetOptions"
            :destination-type-options="destinationTypeOptions"
        />
    </CmsAdminLayout>
</template>

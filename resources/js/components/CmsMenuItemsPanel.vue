<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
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
import { computed, ref, watch } from 'vue';

import type { CmsMenuItemRow, CmsMenuWorkspace, CmsSelectOption } from '../types';

const props = defineProps<{
    workspace: CmsMenuWorkspace;
    baseUrl: string;
    canUpdate: boolean;
    targetOptions: CmsSelectOption[];
    destinationTypeOptions: CmsSelectOption[];
}>();

const showForm = ref(false);
const editingItemId = ref<number | null>(null);
const itemForm = useForm({
    label: '',
    parent_id: '',
    destination_type: 'page',
    page_id: '',
    url: '',
    target: '_self',
    icon: '',
    is_visible: true,
});

const itemEndpointPrefix = computed(() => `${props.baseUrl}/${props.workspace.menu.id}/items`);
const parentOptionsWithRoot = computed(() => [
    { value: '', label: 'Top level (no parent)' },
    ...props.workspace.parentItemOptions.filter((option) => option.value !== String(editingItemId.value ?? '')),
]);
const pageOptionsWithPlaceholder = computed(() => [
    { value: '', label: 'Select a page...' },
    ...props.workspace.pageOptions,
]);

watch(() => props.workspace.menu.id, () => {
    showForm.value = false;
    editingItemId.value = null;
});

function openCreate(): void {
    editingItemId.value = null;
    itemForm.reset();
    itemForm.clearErrors();
    itemForm.destination_type = 'page';
    itemForm.target = '_self';
    itemForm.is_visible = true;
    showForm.value = true;
}

function openEdit(item: CmsMenuItemRow): void {
    editingItemId.value = item.id;
    itemForm.clearErrors();
    itemForm.label = item.label;
    itemForm.parent_id = item.parent_id === null ? '' : String(item.parent_id);
    itemForm.destination_type = item.destination_type;
    itemForm.page_id = item.page_id === null ? '' : String(item.page_id);
    itemForm.url = item.url;
    itemForm.target = item.target;
    itemForm.icon = item.icon;
    itemForm.is_visible = item.is_visible;
    showForm.value = true;
}

function submitItem(): void {
    if (editingItemId.value === null) {
        itemForm.post(itemEndpointPrefix.value, {
            preserveScroll: true,
            onSuccess: () => {
                showForm.value = false;
            },
        });

        return;
    }

    itemForm.patch(`${itemEndpointPrefix.value}/${editingItemId.value}`, {
        preserveScroll: true,
        onSuccess: () => {
            showForm.value = false;
        },
    });
}

function postAction(itemId: number, action: string): void {
    router.post(`${itemEndpointPrefix.value}/${itemId}/${action}`, {}, { preserveScroll: true });
}

function deleteItem(itemId: number): void {
    router.delete(`${itemEndpointPrefix.value}/${itemId}`, { preserveScroll: true });
}
</script>

<template>
    <div
        data-cms-menu-items-workspace
        class="space-y-4"
    >
        <StudeoCard>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <StudeoHeading
                            level="2"
                            size="md"
                        >
                            {{ workspace.menu.name }}
                        </StudeoHeading>
                        <StudeoBadge
                            variant="neutral"
                            class="font-mono"
                        >
                            {{ workspace.menu.key }}
                        </StudeoBadge>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-(color:--studeo-color-text-muted)">
                        <span data-cms-menu-root-cap>
                            Root items: {{ workspace.menu.root_item_count }}
                            <template v-if="workspace.menu.max_root_items !== null">/ {{ workspace.menu.max_root_items }}</template>
                        </span>
                        <span data-cms-menu-depth-cap>Max depth: {{ workspace.menu.max_depth }}</span>
                    </div>
                </div>
                <StudeoButton
                    v-if="canUpdate"
                    variant="primary"
                    size="sm"
                    data-cms-menu-items-create
                    @click="openCreate"
                >
                    Add item
                </StudeoButton>
            </div>
        </StudeoCard>

        <StudeoCard
            v-if="showForm"
            data-cms-menu-item-form
        >
            <form
                class="space-y-4"
                @submit.prevent="submitItem"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <StudeoInput
                        v-model="itemForm.label"
                        label="Label"
                        data-cms-menu-item-label-input
                        :error="itemForm.errors.label"
                    />
                    <StudeoSelect
                        v-model="itemForm.parent_id"
                        label="Parent item"
                        data-cms-menu-item-parent-select
                        :options="parentOptionsWithRoot"
                    />
                    <StudeoSelect
                        v-model="itemForm.destination_type"
                        label="Destination type"
                        data-cms-menu-item-type-select
                        :options="destinationTypeOptions"
                    />
                    <StudeoSelect
                        v-if="itemForm.destination_type === 'page'"
                        v-model="itemForm.page_id"
                        label="CMS Page"
                        data-cms-menu-item-page-select
                        :options="pageOptionsWithPlaceholder"
                        :error="itemForm.errors.page_id"
                    />
                    <StudeoInput
                        v-else
                        v-model="itemForm.url"
                        label="URL"
                        data-cms-menu-item-url-input
                        :error="itemForm.errors.url"
                    />
                    <StudeoSelect
                        v-model="itemForm.target"
                        label="Target"
                        :options="targetOptions"
                    />
                    <StudeoInput
                        v-model="itemForm.icon"
                        label="Icon"
                    />
                </div>

                <StudeoCheckbox
                    v-model="itemForm.is_visible"
                    label="Visible in navigation"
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
                        :loading="itemForm.processing"
                        data-cms-menu-item-save
                    >
                        Save item
                    </StudeoButton>
                </div>
            </form>
        </StudeoCard>

        <StudeoTable variant="striped">
            <template #head>
                <StudeoTableColumn>Label</StudeoTableColumn>
                <StudeoTableColumn>Destination</StudeoTableColumn>
                <StudeoTableColumn>Visibility</StudeoTableColumn>
                <StudeoTableColumn>Actions</StudeoTableColumn>
            </template>

            <template
                v-if="workspace.items.length === 0"
                #empty
            >
                No items in this menu yet.
            </template>

            <StudeoTableRow
                v-for="item in workspace.items"
                :key="item.id"
                :data-cms-menu-item-row="String(item.id)"
            >
                <StudeoTableCell>
                    <span :style="{ paddingInlineStart: `${item.indent * 1.25}rem` }">
                        <span
                            v-if="item.indent > 0"
                            class="mr-1 text-(color:--studeo-color-text-muted)"
                        >└</span>
                        {{ item.label }}
                    </span>
                </StudeoTableCell>
                <StudeoTableCell class="font-mono text-xs">
                    {{ item.destination }}
                </StudeoTableCell>
                <StudeoTableCell>
                    <StudeoBadge :variant="item.is_visible ? 'success' : 'neutral'">
                        {{ item.is_visible ? 'Visible' : 'Hidden' }}
                    </StudeoBadge>
                </StudeoTableCell>
                <StudeoTableCell>
                    <div
                        v-if="canUpdate"
                        class="flex flex-wrap items-center gap-1"
                    >
                        <StudeoButton
                            size="sm"
                            variant="ghost"
                            :disabled="!item.can_move_up"
                            :data-cms-menu-item-move-up="String(item.id)"
                            @click="postAction(item.id, 'move-up')"
                        >
                            Up
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="ghost"
                            :disabled="!item.can_move_down"
                            :data-cms-menu-item-move-down="String(item.id)"
                            @click="postAction(item.id, 'move-down')"
                        >
                            Down
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="ghost"
                            :disabled="!item.can_indent"
                            :data-cms-menu-item-indent="String(item.id)"
                            @click="postAction(item.id, 'indent')"
                        >
                            Indent
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="ghost"
                            :disabled="!item.can_outdent"
                            :data-cms-menu-item-outdent="String(item.id)"
                            @click="postAction(item.id, 'outdent')"
                        >
                            Outdent
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="secondary"
                            :data-cms-menu-item-toggle="String(item.id)"
                            @click="postAction(item.id, 'toggle')"
                        >
                            {{ item.is_visible ? 'Hide' : 'Show' }}
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="secondary"
                            :data-cms-menu-item-edit="String(item.id)"
                            @click="openEdit(item)"
                        >
                            Edit
                        </StudeoButton>
                        <StudeoButton
                            size="sm"
                            variant="danger"
                            :data-cms-menu-item-delete="String(item.id)"
                            @click="deleteItem(item.id)"
                        >
                            Delete
                        </StudeoButton>
                    </div>
                </StudeoTableCell>
            </StudeoTableRow>
        </StudeoTable>
    </div>
</template>

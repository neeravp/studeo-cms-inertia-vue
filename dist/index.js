import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createSlots, createTextVNode, createVNode, defineComponent, normalizeClass, normalizeStyle, openBlock, provide, ref, renderList, renderSlot, toDisplayString, unref, vModelText, watch, withCtx, withDirectives, withModifiers } from "vue";
import { Head, Link, router, useForm, usePage } from "@inertiajs/vue3";
import { CONTENT_RENDERERS_KEY, ContentDocument, useContentRenderers } from "@studeo/content-inertia-vue";
import { StudeoAlert, StudeoBadge, StudeoButton, StudeoCard, StudeoCheckbox, StudeoField, StudeoHeading, StudeoInput, StudeoSelect, StudeoTable, StudeoTableCell, StudeoTableColumn, StudeoTableRow, StudeoTextarea } from "@studeo/vue-ui";
// resources/js/components/CmsAdminLayout.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$10 = {
	"data-cms-admin-shell": "",
	class: "studeo-cms-shell min-h-screen"
};
var _hoisted_2$10 = { class: "border-b border-(color:--studeo-color-border) bg-(color:--studeo-color-surface)" };
var _hoisted_3$10 = { class: "mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4" };
var _hoisted_4$10 = { class: "flex flex-wrap items-center gap-4" };
var _hoisted_5$10 = {
	"data-cms-admin-nav": "",
	class: "flex flex-wrap items-center gap-2",
	"aria-label": "CMS administration"
};
var _hoisted_6$6 = { class: "flex items-center gap-2" };
var _hoisted_7$5 = { class: "mx-auto max-w-6xl space-y-6 px-4 py-6" };
// resources/js/components/CmsAdminLayout.vue
var CmsAdminLayout_default = /* @__PURE__ */ defineComponent({
	__name: "CmsAdminLayout",
	props: { shell: {} },
	setup(__props) {
		const props = __props;
		const page = usePage();
		const cmsError = computed(() => {
			if (props.shell.flash.error) return props.shell.flash.error;
			return (page.props.errors ?? {}).cms ?? null;
		});
		function navClass(section) {
			const base = "rounded-(--studeo-radius-control) px-3 py-1.5 text-sm font-medium transition-colors";
			if (props.shell.activeSection === section) return `${base} bg-(color:--studeo-color-accent) text-(color:--studeo-color-accent-foreground)`;
			return `${base} text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)`;
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", _hoisted_1$10, [createElementVNode("header", _hoisted_2$10, [createElementVNode("div", _hoisted_3$10, [createElementVNode("div", _hoisted_4$10, [_cache[4] || (_cache[4] = createElementVNode("span", { class: "text-base font-semibold text-(color:--studeo-color-text)" }, "Studeo CMS Admin", -1)), createElementVNode("nav", _hoisted_5$10, [
				createVNode(unref(Link), {
					"data-cms-nav": "pages",
					href: __props.shell.routes.pagesIndex,
					class: normalizeClass(navClass("pages"))
				}, {
					default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode(" Pages ", -1)])]),
					_: 1
				}, 8, ["href", "class"]),
				createVNode(unref(Link), {
					"data-cms-nav": "fragments",
					href: __props.shell.routes.fragmentsIndex,
					class: normalizeClass(navClass("fragments"))
				}, {
					default: withCtx(() => [..._cache[1] || (_cache[1] = [createTextVNode(" Fragments ", -1)])]),
					_: 1
				}, 8, ["href", "class"]),
				createVNode(unref(Link), {
					"data-cms-nav": "redirects",
					href: __props.shell.routes.redirectsIndex,
					class: normalizeClass(navClass("redirects"))
				}, {
					default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode(" Redirects ", -1)])]),
					_: 1
				}, 8, ["href", "class"]),
				__props.shell.menusEnabled && __props.shell.routes.menusIndex ? (openBlock(), createBlock(unref(Link), {
					key: 0,
					"data-cms-nav": "menus",
					href: __props.shell.routes.menusIndex,
					class: normalizeClass(navClass("menus"))
				}, {
					default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode(" Menus ", -1)])]),
					_: 1
				}, 8, ["href", "class"])) : createCommentVNode("", true)
			])]), createElementVNode("div", _hoisted_6$6, [__props.shell.structureFrozen ? (openBlock(), createBlock(unref(StudeoBadge), {
				key: 0,
				variant: "warning",
				"data-cms-shell-frozen-badge": ""
			}, {
				default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode(" Structure frozen ", -1)])]),
				_: 1
			})) : createCommentVNode("", true)])])]), createElementVNode("main", _hoisted_7$5, [
				__props.shell.flash.status ? (openBlock(), createBlock(unref(StudeoAlert), {
					key: 0,
					variant: "success",
					"data-cms-status-message": ""
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(__props.shell.flash.status), 1)]),
					_: 1
				})) : createCommentVNode("", true),
				cmsError.value ? (openBlock(), createBlock(unref(StudeoAlert), {
					key: 1,
					variant: "danger",
					"data-cms-error-message": ""
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(cmsError.value), 1)]),
					_: 1
				})) : createCommentVNode("", true),
				renderSlot(_ctx.$slots, "default")
			])]);
		};
	}
});
// resources/js/timeline.ts
function clampFloat(value, min, max) {
	const parsed = typeof value === "number" ? value : Number(value);
	if (!Number.isFinite(parsed)) return min;
	return Math.round(Math.max(min, Math.min(max, parsed)) * 100) / 100;
}
function normalizeEmphasis(value) {
	return value === "critical" ? "critical" : "normal";
}
function formatPercent(value) {
	const clamped = clampFloat(value, 0, 100);
	return `${Number(clamped.toFixed(2))}%`;
}
function clampLength(start, length) {
	const startValue = clampFloat(start, 0, 100);
	return formatPercent(clampFloat(length, 0, Math.max(0, 100 - startValue)));
}
function normalizeColumns(columns) {
	if (!Array.isArray(columns)) return [
		"Phase 1",
		"Phase 2",
		"Phase 3",
		"Phase 4"
	];
	const trimmed = columns.map((column) => typeof column === "string" ? column.trim() : String(column ?? "").trim()).filter((column) => column !== "");
	return trimmed.length > 0 ? trimmed : [
		"Phase 1",
		"Phase 2",
		"Phase 3",
		"Phase 4"
	];
}
function normalizeRow(index, raw) {
	const row = raw !== null && typeof raw === "object" ? raw : {};
	const start = clampFloat(row.start_pct ?? 0, 0, 100);
	const length = clampFloat(row.length_pct ?? 0, 0, Math.max(0, 100 - start));
	return {
		position: typeof row.position === "number" && Number.isFinite(row.position) ? Math.trunc(row.position) : index,
		label: typeof row.label === "string" ? row.label.trim() : String(row.label ?? "").trim(),
		start_pct: start,
		length_pct: length,
		emphasis: normalizeEmphasis(row.emphasis)
	};
}
function normalizeTimelinePayload(payload) {
	const data = payload !== null && typeof payload === "object" ? payload : {};
	const rawFirstLabel = typeof data.first_column_label === "string" ? data.first_column_label.trim() : "";
	return {
		title: typeof data.title === "string" ? data.title.trim() : "",
		subtitle: typeof data.subtitle === "string" ? data.subtitle.trim() : "",
		first_column_label: rawFirstLabel === "" ? "Workstream" : rawFirstLabel,
		columns: normalizeColumns(data.columns),
		rows: Array.isArray(data.rows) ? data.rows.map((row, index) => normalizeRow(index, row)) : []
	};
}
// resources/js/components/CmsTimelineBlock.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$9 = {
	"data-cms-timeline": "",
	class: "studeo-cms-timeline"
};
var _hoisted_2$9 = {
	key: 0,
	class: "studeo-cms-timeline-header space-y-1"
};
var _hoisted_3$9 = {
	key: 0,
	"data-cms-timeline-title": "",
	class: "text-base font-semibold"
};
var _hoisted_4$9 = {
	key: 1,
	"data-cms-timeline-subtitle": "",
	class: "text-sm text-(color:--studeo-color-text-muted)"
};
var _hoisted_5$9 = { class: "overflow-x-auto" };
var _hoisted_6$5 = { class: "studeo-cms-timeline-grid" };
var _hoisted_7$4 = { scope: "col" };
var _hoisted_8$4 = { key: 0 };
var _hoisted_9$4 = ["colspan"];
var _hoisted_10$2 = ["data-cms-timeline-row"];
var _hoisted_11$2 = {
	scope: "row",
	class: "font-medium"
};
var _hoisted_12$1 = ["colspan"];
var _hoisted_13$1 = { class: "studeo-cms-timeline-track" };
var _hoisted_14$1 = [
	"aria-label",
	"aria-valuenow",
	"data-cms-timeline-emphasis"
];
// resources/js/components/CmsTimelineBlock.vue
var CmsTimelineBlock_default = /* @__PURE__ */ defineComponent({
	__name: "CmsTimelineBlock",
	props: {
		payload: {},
		block: {}
	},
	setup(__props) {
		const props = __props;
		const timeline = computed(() => normalizeTimelinePayload(props.payload ?? props.block?.payload ?? null));
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("section", _hoisted_1$9, [timeline.value.title !== "" || timeline.value.subtitle !== "" ? (openBlock(), createElementBlock("header", _hoisted_2$9, [timeline.value.title !== "" ? (openBlock(), createElementBlock("h3", _hoisted_3$9, toDisplayString(timeline.value.title), 1)) : createCommentVNode("", true), timeline.value.subtitle !== "" ? (openBlock(), createElementBlock("p", _hoisted_4$9, toDisplayString(timeline.value.subtitle), 1)) : createCommentVNode("", true)])) : createCommentVNode("", true), createElementVNode("div", _hoisted_5$9, [createElementVNode("table", _hoisted_6$5, [createElementVNode("thead", null, [createElementVNode("tr", null, [createElementVNode("th", _hoisted_7$4, toDisplayString(timeline.value.first_column_label), 1), (openBlock(true), createElementBlock(Fragment, null, renderList(timeline.value.columns, (column, colIndex) => {
				return openBlock(), createElementBlock("th", {
					key: colIndex,
					scope: "col"
				}, toDisplayString(column), 1);
			}), 128))])]), createElementVNode("tbody", null, [timeline.value.rows.length === 0 ? (openBlock(), createElementBlock("tr", _hoisted_8$4, [createElementVNode("td", {
				colspan: timeline.value.columns.length + 1,
				class: "text-sm text-(color:--studeo-color-text-muted)"
			}, " No timeline rows configured. ", 8, _hoisted_9$4)])) : createCommentVNode("", true), (openBlock(true), createElementBlock(Fragment, null, renderList(timeline.value.rows, (row, rowIndex) => {
				return openBlock(), createElementBlock("tr", {
					key: rowIndex,
					"data-cms-timeline-row": rowIndex
				}, [createElementVNode("th", _hoisted_11$2, toDisplayString(row.label), 1), createElementVNode("td", { colspan: timeline.value.columns.length }, [createElementVNode("div", _hoisted_13$1, [createElementVNode("div", {
					class: "studeo-cms-timeline-bar",
					role: "progressbar",
					"aria-label": row.label || `Timeline item ${rowIndex + 1}`,
					"aria-valuemin": "0",
					"aria-valuemax": "100",
					"aria-valuenow": Math.round(row.length_pct),
					"data-cms-timeline-emphasis": row.emphasis,
					style: normalizeStyle({
						"--start": unref(formatPercent)(row.start_pct),
						"--length": unref(clampLength)(row.start_pct, row.length_pct)
					})
				}, null, 12, _hoisted_14$1)])], 8, _hoisted_12$1)], 8, _hoisted_10$2);
			}), 128))])])])]);
		};
	}
});
// resources/js/components/CmsTimelineEditor.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$8 = {
	"data-cms-timeline-editor": "",
	class: "space-y-4"
};
var _hoisted_2$8 = { class: "space-y-2 border-t border-(color:--studeo-color-border) pt-3" };
var _hoisted_3$8 = { class: "flex items-center justify-between gap-2" };
var _hoisted_4$8 = { class: "flex-1" };
var _hoisted_5$8 = { class: "space-y-3 border-t border-(color:--studeo-color-border) pt-3" };
var _hoisted_6$4 = { class: "flex items-center justify-between gap-2" };
var _hoisted_7$3 = ["data-cms-timeline-editor-row"];
var _hoisted_8$3 = { class: "grid grid-cols-3 gap-2" };
var _hoisted_9$3 = { class: "flex items-center justify-end gap-2" };
// resources/js/components/CmsTimelineEditor.vue
var CmsTimelineEditor_default = /* @__PURE__ */ defineComponent({
	__name: "CmsTimelineEditor",
	props: { modelValue: {} },
	emits: ["update:modelValue"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const state = computed(() => normalizeTimelinePayload(props.modelValue));
		const emphasisOptions = [{
			value: "normal",
			label: "Normal"
		}, {
			value: "critical",
			label: "Critical"
		}];
		function emitNext(next) {
			emit("update:modelValue", {
				title: next.title,
				subtitle: next.subtitle,
				first_column_label: next.first_column_label,
				columns: [...next.columns],
				rows: next.rows.map((row, index) => ({
					position: index,
					label: row.label,
					start_pct: row.start_pct,
					length_pct: row.length_pct,
					emphasis: row.emphasis
				}))
			});
		}
		function updateHeaderField(field, value) {
			emitNext({
				...state.value,
				[field]: value
			});
		}
		function updateColumn(index, value) {
			const columns = [...state.value.columns];
			columns[index] = value;
			emitNext({
				...state.value,
				columns
			});
		}
		function addColumn() {
			const columns = [...state.value.columns, `Phase ${state.value.columns.length + 1}`];
			emitNext({
				...state.value,
				columns
			});
		}
		function removeColumn(index) {
			if (state.value.columns.length <= 1) return;
			const columns = state.value.columns.filter((_, colIndex) => colIndex !== index);
			emitNext({
				...state.value,
				columns
			});
		}
		function updateRow(index, patch) {
			const rows = state.value.rows.map((row, rowIndex) => {
				if (rowIndex !== index) return row;
				const start = patch.start_pct ?? row.start_pct;
				const clampedStart = Number.isFinite(start) ? Math.max(0, Math.min(100, start)) : 0;
				const rawLength = patch.length_pct ?? row.length_pct;
				const clampedLength = Number.isFinite(rawLength) ? Math.max(0, Math.min(100 - clampedStart, rawLength)) : 0;
				return {
					...row,
					...patch,
					start_pct: clampedStart,
					length_pct: clampedLength,
					emphasis: normalizeEmphasis(patch.emphasis ?? row.emphasis)
				};
			});
			emitNext({
				...state.value,
				rows
			});
		}
		function addRow() {
			const rows = [...state.value.rows, {
				position: state.value.rows.length,
				label: `Milestone ${state.value.rows.length + 1}`,
				start_pct: 0,
				length_pct: 25,
				emphasis: "normal"
			}];
			emitNext({
				...state.value,
				rows
			});
		}
		function removeRow(index) {
			const rows = state.value.rows.filter((_, rowIndex) => rowIndex !== index);
			emitNext({
				...state.value,
				rows
			});
		}
		function moveRow(index, direction) {
			const target = index + direction;
			if (target < 0 || target >= state.value.rows.length) return;
			const rows = [...state.value.rows];
			const [moved] = rows.splice(index, 1);
			rows.splice(target, 0, moved);
			emitNext({
				...state.value,
				rows
			});
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", _hoisted_1$8, [
				createVNode(unref(StudeoInput), {
					label: "Title",
					"data-cms-timeline-editor-title": "",
					"model-value": state.value.title,
					"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => updateHeaderField("title", $event))
				}, null, 8, ["model-value"]),
				createVNode(unref(StudeoInput), {
					label: "Subtitle",
					"data-cms-timeline-editor-subtitle": "",
					"model-value": state.value.subtitle,
					"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => updateHeaderField("subtitle", $event))
				}, null, 8, ["model-value"]),
				createVNode(unref(StudeoInput), {
					label: "First column label",
					"data-cms-timeline-editor-first-column": "",
					"model-value": state.value.first_column_label,
					"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => updateHeaderField("first_column_label", $event))
				}, null, 8, ["model-value"]),
				createElementVNode("div", _hoisted_2$8, [createElementVNode("div", _hoisted_3$8, [_cache[4] || (_cache[4] = createElementVNode("span", { class: "text-sm font-medium text-(color:--studeo-color-text)" }, "Columns", -1)), createVNode(unref(StudeoButton), {
					size: "sm",
					variant: "secondary",
					"data-cms-timeline-add-column": "",
					onClick: addColumn
				}, {
					default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode(" Add column ", -1)])]),
					_: 1
				})]), (openBlock(true), createElementBlock(Fragment, null, renderList(state.value.columns, (column, colIndex) => {
					return openBlock(), createElementBlock("div", {
						key: colIndex,
						class: "flex items-end gap-2"
					}, [createElementVNode("div", _hoisted_4$8, [createVNode(unref(StudeoInput), {
						label: `Column ${colIndex + 1}`,
						"data-cms-timeline-column-input": String(colIndex),
						"model-value": column,
						"onUpdate:modelValue": ($event) => updateColumn(colIndex, $event)
					}, null, 8, [
						"label",
						"data-cms-timeline-column-input",
						"model-value",
						"onUpdate:modelValue"
					])]), createVNode(unref(StudeoButton), {
						size: "sm",
						variant: "ghost",
						disabled: state.value.columns.length <= 1,
						"data-cms-timeline-remove-column": String(colIndex),
						onClick: ($event) => removeColumn(colIndex)
					}, {
						default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode(" Remove ", -1)])]),
						_: 1
					}, 8, [
						"disabled",
						"data-cms-timeline-remove-column",
						"onClick"
					])]);
				}), 128))]),
				createElementVNode("div", _hoisted_5$8, [createElementVNode("div", _hoisted_6$4, [_cache[7] || (_cache[7] = createElementVNode("span", { class: "text-sm font-medium text-(color:--studeo-color-text)" }, "Rows", -1)), createVNode(unref(StudeoButton), {
					size: "sm",
					variant: "secondary",
					"data-cms-timeline-add-row": "",
					onClick: addRow
				}, {
					default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode(" Add row ", -1)])]),
					_: 1
				})]), (openBlock(true), createElementBlock(Fragment, null, renderList(state.value.rows, (row, rowIndex) => {
					return openBlock(), createElementBlock("div", {
						key: rowIndex,
						"data-cms-timeline-editor-row": String(rowIndex),
						class: "space-y-2 rounded-(--studeo-radius-control) border border-(color:--studeo-color-border) p-3"
					}, [
						createVNode(unref(StudeoInput), {
							label: "Row label",
							"data-cms-timeline-row-label": String(rowIndex),
							"model-value": row.label,
							"onUpdate:modelValue": ($event) => updateRow(rowIndex, { label: $event })
						}, null, 8, [
							"data-cms-timeline-row-label",
							"model-value",
							"onUpdate:modelValue"
						]),
						createElementVNode("div", _hoisted_8$3, [
							createVNode(unref(StudeoInput), {
								type: "number",
								label: "Start %",
								"data-cms-timeline-row-start": String(rowIndex),
								"model-value": String(row.start_pct),
								"onUpdate:modelValue": ($event) => updateRow(rowIndex, { start_pct: Number($event) })
							}, null, 8, [
								"data-cms-timeline-row-start",
								"model-value",
								"onUpdate:modelValue"
							]),
							createVNode(unref(StudeoInput), {
								type: "number",
								label: "Length %",
								"data-cms-timeline-row-length": String(rowIndex),
								"model-value": String(row.length_pct),
								"onUpdate:modelValue": ($event) => updateRow(rowIndex, { length_pct: Number($event) })
							}, null, 8, [
								"data-cms-timeline-row-length",
								"model-value",
								"onUpdate:modelValue"
							]),
							createVNode(unref(StudeoSelect), {
								label: "Emphasis",
								"data-cms-timeline-row-emphasis": String(rowIndex),
								"model-value": row.emphasis,
								options: emphasisOptions,
								"onUpdate:modelValue": ($event) => updateRow(rowIndex, { emphasis: unref(normalizeEmphasis)($event) })
							}, null, 8, [
								"data-cms-timeline-row-emphasis",
								"model-value",
								"onUpdate:modelValue"
							])
						]),
						createElementVNode("div", _hoisted_9$3, [
							createVNode(unref(StudeoButton), {
								size: "sm",
								variant: "ghost",
								disabled: rowIndex === 0,
								"data-cms-timeline-row-up": String(rowIndex),
								onClick: ($event) => moveRow(rowIndex, -1)
							}, {
								default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode(" Up ", -1)])]),
								_: 1
							}, 8, [
								"disabled",
								"data-cms-timeline-row-up",
								"onClick"
							]),
							createVNode(unref(StudeoButton), {
								size: "sm",
								variant: "ghost",
								disabled: rowIndex === state.value.rows.length - 1,
								"data-cms-timeline-row-down": String(rowIndex),
								onClick: ($event) => moveRow(rowIndex, 1)
							}, {
								default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode(" Down ", -1)])]),
								_: 1
							}, 8, [
								"disabled",
								"data-cms-timeline-row-down",
								"onClick"
							]),
							createVNode(unref(StudeoButton), {
								size: "sm",
								variant: "danger",
								"data-cms-timeline-row-remove": String(rowIndex),
								onClick: ($event) => removeRow(rowIndex)
							}, {
								default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode(" Remove ", -1)])]),
								_: 1
							}, 8, ["data-cms-timeline-row-remove", "onClick"])
						])
					], 8, _hoisted_7$3);
				}), 128))])
			]);
		};
	}
});
// resources/js/Pages/Cms/FragmentEditor.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$7 = ["content"];
var _hoisted_2$7 = {
	"data-cms-fragment-visual-editor": "",
	class: "space-y-6"
};
var _hoisted_3$7 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_4$7 = { class: "space-y-1" };
var _hoisted_5$7 = { class: "flex items-center gap-2 text-sm text-(color:--studeo-color-text-muted)" };
var _hoisted_6$3 = { class: "font-mono" };
// resources/js/Pages/Cms/FragmentEditor.vue
var FragmentEditor_default = /* @__PURE__ */ defineComponent({
	__name: "FragmentEditor",
	props: {
		fragment: {},
		fragmentName: {},
		fragmentKey: {},
		fragmentEnabled: { type: Boolean },
		contentAuthorized: { type: Boolean },
		editor: {},
		backUrl: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const existingRenderers = useContentRenderers();
		provide(CONTENT_RENDERERS_KEY, {
			...existingRenderers,
			blocks: {
				timeline: CmsTimelineBlock_default,
				...existingRenderers.blocks
			},
			blockEditors: {
				timeline: CmsTimelineEditor_default,
				...existingRenderers.blockEditors
			}
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$7)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [createElementVNode("div", _hoisted_2$7, [createElementVNode("div", _hoisted_3$7, [createElementVNode("div", _hoisted_4$7, [createVNode(unref(StudeoHeading), {
					level: "1",
					size: "lg"
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(__props.fragmentName), 1)]),
					_: 1
				}), createElementVNode("div", _hoisted_5$7, [createElementVNode("span", _hoisted_6$3, toDisplayString(__props.fragmentKey), 1), createVNode(unref(StudeoBadge), { variant: __props.fragmentEnabled ? "success" : "neutral" }, {
					default: withCtx(() => [createTextVNode(toDisplayString(__props.fragmentEnabled ? "enabled" : "disabled"), 1)]),
					_: 1
				}, 8, ["variant"])])]), createVNode(unref(Link), {
					href: __props.backUrl,
					"data-cms-back-to-fragments": "",
					class: "inline-flex h-9 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-3 text-sm font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
				}, {
					default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode(" Back to fragments ", -1)])]),
					_: 1
				}, 8, ["href"])]), !__props.contentAuthorized || __props.editor === null ? (openBlock(), createBlock(unref(StudeoAlert), {
					key: 0,
					variant: "danger",
					"data-cms-content-unauthorized": ""
				}, {
					default: withCtx(() => [..._cache[1] || (_cache[1] = [createTextVNode(" You are not authorized to view or edit the content document for this fragment. ", -1)])]),
					_: 1
				})) : (openBlock(), createBlock(unref(ContentDocument), {
					key: 1,
					document: __props.editor.document,
					editable: __props.editor.editable,
					"has-draft": Boolean(__props.editor.has_draft),
					"has-published": Boolean(__props.editor.has_published),
					"section-policies": __props.editor.section_policies,
					"editable-fields": __props.editor.editable_fields,
					abilities: __props.editor.abilities,
					endpoints: __props.editor.endpoints,
					presets: __props.editor.presets,
					"block-types": __props.editor.block_types,
					"embeds-enabled": Boolean(__props.editor.embeds_enabled),
					"hide-empty-article-controls": Boolean(__props.editor.hide_empty_article_controls),
					"hide-empty-section-controls": Boolean(__props.editor.hide_empty_section_controls),
					"upload-max-kb": __props.editor.upload_max_kb,
					"list-max-depth": __props.editor.list_max_depth,
					class: "space-y-8"
				}, null, 8, [
					"document",
					"editable",
					"has-draft",
					"has-published",
					"section-policies",
					"editable-fields",
					"abilities",
					"endpoints",
					"presets",
					"block-types",
					"embeds-enabled",
					"hide-empty-article-controls",
					"hide-empty-section-controls",
					"upload-max-kb",
					"list-max-depth"
				]))])]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/Pages/Cms/Fragments.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$6 = ["content"];
var _hoisted_2$6 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_3$6 = { class: "grid gap-4 md:grid-cols-2" };
var _hoisted_4$6 = { class: "flex items-center justify-end gap-2" };
var _hoisted_5$6 = { class: "flex flex-wrap items-center gap-1" };
// resources/js/Pages/Cms/Fragments.vue
var Fragments_default = /* @__PURE__ */ defineComponent({
	__name: "Fragments",
	props: {
		rows: {},
		blueprintOptions: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const props = __props;
		const showForm = ref(false);
		const editingFragmentId = ref(null);
		const confirmDeleteId = ref(null);
		const form = useForm({
			key: "",
			name: "",
			description: "",
			blueprint_key: "",
			is_enabled: true
		});
		const structuralLocked = computed(() => editingFragmentId.value !== null && props.shell.structureFrozen);
		const blueprintSelectOptions = computed(() => [{
			value: "",
			label: "None"
		}, ...props.blueprintOptions]);
		function openCreate() {
			if (!props.shell.capabilities.canCreateFragment) return;
			editingFragmentId.value = null;
			form.reset();
			form.clearErrors();
			form.is_enabled = true;
			showForm.value = true;
		}
		function openEdit(row) {
			editingFragmentId.value = row.id;
			form.clearErrors();
			form.key = row.key;
			form.name = row.name;
			form.description = row.description;
			form.blueprint_key = row.blueprint_key;
			form.is_enabled = row.is_enabled;
			showForm.value = true;
		}
		function saveFragment() {
			const onSuccess = () => {
				showForm.value = false;
			};
			if (editingFragmentId.value === null) {
				form.post(props.shell.routes.fragmentsStore, {
					preserveScroll: true,
					onSuccess
				});
				return;
			}
			form.patch(`${props.shell.routes.fragmentsIndex}/${editingFragmentId.value}`, {
				preserveScroll: true,
				onSuccess
			});
		}
		function toggleFragment(fragmentId) {
			router.post(`${props.shell.routes.fragmentsIndex}/${fragmentId}/toggle`, {}, { preserveScroll: true });
		}
		function deleteFragment(fragmentId) {
			router.delete(`${props.shell.routes.fragmentsIndex}/${fragmentId}`, {
				preserveScroll: true,
				onSuccess: () => {
					confirmDeleteId.value = null;
				}
			});
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$6)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [
					createElementVNode("div", _hoisted_2$6, [createVNode(unref(StudeoHeading), {
						level: "1",
						size: "lg"
					}, {
						default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode(" Fragments ", -1)])]),
						_: 1
					}), __props.shell.capabilities.canCreateFragment ? (openBlock(), createBlock(unref(StudeoButton), {
						key: 0,
						variant: "primary",
						"data-cms-fragments-create": "",
						onClick: openCreate
					}, {
						default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode(" New fragment ", -1)])]),
						_: 1
					})) : createCommentVNode("", true)]),
					__props.shell.structureFrozen ? (openBlock(), createBlock(unref(StudeoAlert), {
						key: 0,
						variant: "warning",
						"data-cms-structure-frozen-notice": ""
					}, {
						default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode(" CMS structure is frozen. Creating or deleting fragments and modifying fragment keys or blueprints are disabled; display metadata, toggles, and visual editing remain enabled. ", -1)])]),
						_: 1
					})) : createCommentVNode("", true),
					showForm.value ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 1,
						"data-cms-fragment-form": ""
					}, {
						default: withCtx(() => [createElementVNode("form", {
							class: "space-y-4",
							onSubmit: withModifiers(saveFragment, ["prevent"])
						}, [
							createElementVNode("div", _hoisted_3$6, [
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).key,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(form).key = $event),
									label: "Key",
									"data-cms-fragment-key-input": "",
									disabled: structuralLocked.value,
									error: unref(form).errors.key
								}, null, 8, [
									"modelValue",
									"disabled",
									"error"
								]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).name,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(form).name = $event),
									label: "Name",
									"data-cms-fragment-name-input": "",
									error: unref(form).errors.name
								}, null, 8, ["modelValue", "error"]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).blueprint_key,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(form).blueprint_key = $event),
									label: "Blueprint",
									"data-cms-fragment-blueprint-select": "",
									options: blueprintSelectOptions.value,
									disabled: structuralLocked.value
								}, null, 8, [
									"modelValue",
									"options",
									"disabled"
								])
							]),
							createVNode(unref(StudeoTextarea), {
								modelValue: unref(form).description,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => unref(form).description = $event),
								label: "Description",
								"data-cms-fragment-description-input": ""
							}, null, 8, ["modelValue"]),
							createVNode(unref(StudeoCheckbox), {
								modelValue: unref(form).is_enabled,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => unref(form).is_enabled = $event),
								label: "Enabled"
							}, null, 8, ["modelValue"]),
							createElementVNode("div", _hoisted_4$6, [createVNode(unref(StudeoButton), {
								variant: "ghost",
								onClick: _cache[5] || (_cache[5] = ($event) => showForm.value = false)
							}, {
								default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode(" Cancel ", -1)])]),
								_: 1
							}), createVNode(unref(StudeoButton), {
								type: "submit",
								variant: "primary",
								loading: unref(form).processing,
								"data-cms-fragment-save": ""
							}, {
								default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode(" Save fragment ", -1)])]),
								_: 1
							}, 8, ["loading"])])
						], 32)]),
						_: 1
					})) : createCommentVNode("", true),
					createVNode(unref(StudeoTable), { variant: "striped" }, createSlots({
						head: withCtx(() => [
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("Key", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("Name", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("Blueprint", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("Status", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("Actions", -1)])]),
								_: 1
							})
						]),
						default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.rows, (row) => {
							return openBlock(), createBlock(unref(StudeoTableRow), {
								key: row.id,
								"data-cms-fragment-row": String(row.id)
							}, {
								default: withCtx(() => [
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.key), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.name), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.blueprint_key || "—"), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createVNode(unref(StudeoBadge), { variant: row.is_enabled ? "success" : "neutral" }, {
											default: withCtx(() => [createTextVNode(toDisplayString(row.is_enabled ? "enabled" : "disabled"), 1)]),
											_: 2
										}, 1032, ["variant"])]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createElementVNode("div", _hoisted_5$6, [__props.shell.capabilities.canUpdateFragment ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-fragment-edit": String(row.id),
												onClick: ($event) => openEdit(row)
											}, {
												default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode(" Edit ", -1)])]),
												_: 1
											}, 8, ["data-cms-fragment-edit", "onClick"]),
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-fragment-toggle": String(row.id),
												onClick: ($event) => toggleFragment(row.id)
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(row.is_enabled ? "Disable" : "Enable"), 1)]),
												_: 2
											}, 1032, ["data-cms-fragment-toggle", "onClick"]),
											createVNode(unref(Link), {
												href: `${__props.shell.routes.fragmentsIndex}/${row.id}/edit`,
												"data-cms-fragment-visual-edit": String(row.id),
												class: "inline-flex h-7 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-2 text-xs font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
											}, {
												default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode(" Visual edit ", -1)])]),
												_: 1
											}, 8, ["href", "data-cms-fragment-visual-edit"])
										], 64)) : createCommentVNode("", true), __props.shell.capabilities.canDeleteFragment ? (openBlock(), createElementBlock(Fragment, { key: 1 }, [confirmDeleteId.value !== row.id ? (openBlock(), createBlock(unref(StudeoButton), {
											key: 0,
											size: "sm",
											variant: "danger",
											"data-cms-fragment-delete": String(row.id),
											onClick: ($event) => confirmDeleteId.value = row.id
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode(" Delete ", -1)])]),
											_: 1
										}, 8, ["data-cms-fragment-delete", "onClick"])) : (openBlock(), createBlock(unref(StudeoButton), {
											key: 1,
											size: "sm",
											variant: "danger",
											"data-cms-fragment-confirm-delete": String(row.id),
											onClick: ($event) => deleteFragment(row.id)
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode(" Confirm ", -1)])]),
											_: 1
										}, 8, ["data-cms-fragment-confirm-delete", "onClick"]))], 64)) : createCommentVNode("", true)])]),
										_: 2
									}, 1024)
								]),
								_: 2
							}, 1032, ["data-cms-fragment-row"]);
						}), 128))]),
						_: 2
					}, [__props.rows.length === 0 ? {
						name: "empty",
						fn: withCtx(() => [_cache[16] || (_cache[16] = createTextVNode(" No fragments defined yet. ", -1))]),
						key: "0"
					} : void 0]), 1024)
				]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/Pages/Cms/Gallery.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$5 = ["content"];
var _hoisted_2$5 = {
	"data-cms-gallery": "",
	class: "studeo-cms-shell mx-auto max-w-6xl space-y-8 px-4 py-8"
};
var _hoisted_3$5 = { class: "space-y-2 border-b border-(color:--studeo-color-border) pb-4" };
var _hoisted_4$5 = { class: "space-y-3" };
var _hoisted_5$5 = { class: "space-y-3" };
// resources/js/Pages/Cms/Gallery.vue
var Gallery_default = /* @__PURE__ */ defineComponent({
	__name: "Gallery",
	props: {
		timelinePayload: {},
		pagesFixture: {},
		fragmentsFixture: {},
		redirectsFixture: {},
		menusFixture: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$5)]),
				_: 1
			}, 8, ["title"]), createElementVNode("div", _hoisted_2$5, [
				createElementVNode("div", _hoisted_3$5, [createVNode(unref(StudeoBadge), { variant: "accent" }, {
					default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode(" local / testing gallery ", -1)])]),
					_: 1
				}), createVNode(unref(StudeoHeading), {
					level: "1",
					size: "lg"
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(__props.title), 1)]),
					_: 1
				})]),
				createElementVNode("section", _hoisted_4$5, [createVNode(unref(StudeoHeading), {
					level: "2",
					size: "md"
				}, {
					default: withCtx(() => [..._cache[1] || (_cache[1] = [createTextVNode(" Timeline Widget Renderer ", -1)])]),
					_: 1
				}), createVNode(CmsTimelineBlock_default, { payload: __props.timelinePayload }, null, 8, ["payload"])]),
				createElementVNode("section", _hoisted_5$5, [createVNode(unref(StudeoHeading), {
					level: "2",
					size: "md"
				}, {
					default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode(" Admin Contract Preview ", -1)])]),
					_: 1
				}), createVNode(unref(StudeoCard), null, {
					default: withCtx(() => [createVNode(unref(StudeoTable), { variant: "striped" }, {
						head: withCtx(() => [
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode("Title", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode("Path", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("Status", -1)])]),
								_: 1
							})
						]),
						default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.pagesFixture, (row) => {
							return openBlock(), createBlock(unref(StudeoTableRow), { key: String(row.id) }, {
								default: withCtx(() => [
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.title), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.uri_path), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status), 1)]),
										_: 2
									}, 1024)
								]),
								_: 2
							}, 1024);
						}), 128))]),
						_: 1
					})]),
					_: 1
				})])
			])], 64);
		};
	}
});
// resources/js/components/CmsMenuItemsPanel.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$4 = {
	"data-cms-menu-items-workspace": "",
	class: "space-y-4"
};
var _hoisted_2$4 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_3$4 = { class: "space-y-1" };
var _hoisted_4$4 = { class: "flex items-center gap-2" };
var _hoisted_5$4 = { class: "flex flex-wrap items-center gap-2 text-xs text-(color:--studeo-color-text-muted)" };
var _hoisted_6$2 = { "data-cms-menu-root-cap": "" };
var _hoisted_7$2 = { "data-cms-menu-depth-cap": "" };
var _hoisted_8$2 = { class: "grid gap-4 md:grid-cols-2" };
var _hoisted_9$2 = { class: "flex items-center justify-end gap-2" };
var _hoisted_10$1 = {
	key: 0,
	class: "mr-1 text-(color:--studeo-color-text-muted)"
};
var _hoisted_11$1 = {
	key: 0,
	class: "flex flex-wrap items-center gap-1"
};
// resources/js/components/CmsMenuItemsPanel.vue
var CmsMenuItemsPanel_default = /* @__PURE__ */ defineComponent({
	__name: "CmsMenuItemsPanel",
	props: {
		workspace: {},
		baseUrl: {},
		canUpdate: { type: Boolean },
		targetOptions: {},
		destinationTypeOptions: {}
	},
	setup(__props) {
		const props = __props;
		const showForm = ref(false);
		const editingItemId = ref(null);
		const itemForm = useForm({
			label: "",
			parent_id: "",
			destination_type: "page",
			page_id: "",
			url: "",
			target: "_self",
			icon: "",
			is_visible: true
		});
		const itemEndpointPrefix = computed(() => `${props.baseUrl}/${props.workspace.menu.id}/items`);
		const parentOptionsWithRoot = computed(() => [{
			value: "",
			label: "Top level (no parent)"
		}, ...props.workspace.parentItemOptions.filter((option) => option.value !== String(editingItemId.value ?? ""))]);
		const pageOptionsWithPlaceholder = computed(() => [{
			value: "",
			label: "Select a page..."
		}, ...props.workspace.pageOptions]);
		watch(() => props.workspace.menu.id, () => {
			showForm.value = false;
			editingItemId.value = null;
		});
		function openCreate() {
			editingItemId.value = null;
			itemForm.reset();
			itemForm.clearErrors();
			itemForm.destination_type = "page";
			itemForm.target = "_self";
			itemForm.is_visible = true;
			showForm.value = true;
		}
		function openEdit(item) {
			editingItemId.value = item.id;
			itemForm.clearErrors();
			itemForm.label = item.label;
			itemForm.parent_id = item.parent_id === null ? "" : String(item.parent_id);
			itemForm.destination_type = item.destination_type;
			itemForm.page_id = item.page_id === null ? "" : String(item.page_id);
			itemForm.url = item.url;
			itemForm.target = item.target;
			itemForm.icon = item.icon;
			itemForm.is_visible = item.is_visible;
			showForm.value = true;
		}
		function submitItem() {
			if (editingItemId.value === null) {
				itemForm.post(itemEndpointPrefix.value, {
					preserveScroll: true,
					onSuccess: () => {
						showForm.value = false;
					}
				});
				return;
			}
			itemForm.patch(`${itemEndpointPrefix.value}/${editingItemId.value}`, {
				preserveScroll: true,
				onSuccess: () => {
					showForm.value = false;
				}
			});
		}
		function postAction(itemId, action) {
			router.post(`${itemEndpointPrefix.value}/${itemId}/${action}`, {}, { preserveScroll: true });
		}
		function deleteItem(itemId) {
			router.delete(`${itemEndpointPrefix.value}/${itemId}`, { preserveScroll: true });
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", _hoisted_1$4, [
				createVNode(unref(StudeoCard), null, {
					default: withCtx(() => [createElementVNode("div", _hoisted_2$4, [createElementVNode("div", _hoisted_3$4, [createElementVNode("div", _hoisted_4$4, [createVNode(unref(StudeoHeading), {
						level: "2",
						size: "md"
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(__props.workspace.menu.name), 1)]),
						_: 1
					}), createVNode(unref(StudeoBadge), {
						variant: "neutral",
						class: "font-mono"
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(__props.workspace.menu.key), 1)]),
						_: 1
					})]), createElementVNode("div", _hoisted_5$4, [createElementVNode("span", _hoisted_6$2, [createTextVNode(" Root items: " + toDisplayString(__props.workspace.menu.root_item_count) + " ", 1), __props.workspace.menu.max_root_items !== null ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [createTextVNode("/ " + toDisplayString(__props.workspace.menu.max_root_items), 1)], 64)) : createCommentVNode("", true)]), createElementVNode("span", _hoisted_7$2, "Max depth: " + toDisplayString(__props.workspace.menu.max_depth), 1)])]), __props.canUpdate ? (openBlock(), createBlock(unref(StudeoButton), {
						key: 0,
						variant: "primary",
						size: "sm",
						"data-cms-menu-items-create": "",
						onClick: openCreate
					}, {
						default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode(" Add item ", -1)])]),
						_: 1
					})) : createCommentVNode("", true)])]),
					_: 1
				}),
				showForm.value ? (openBlock(), createBlock(unref(StudeoCard), {
					key: 0,
					"data-cms-menu-item-form": ""
				}, {
					default: withCtx(() => [createElementVNode("form", {
						class: "space-y-4",
						onSubmit: withModifiers(submitItem, ["prevent"])
					}, [
						createElementVNode("div", _hoisted_8$2, [
							createVNode(unref(StudeoInput), {
								modelValue: unref(itemForm).label,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(itemForm).label = $event),
								label: "Label",
								"data-cms-menu-item-label-input": "",
								error: unref(itemForm).errors.label
							}, null, 8, ["modelValue", "error"]),
							createVNode(unref(StudeoSelect), {
								modelValue: unref(itemForm).parent_id,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(itemForm).parent_id = $event),
								label: "Parent item",
								"data-cms-menu-item-parent-select": "",
								options: parentOptionsWithRoot.value
							}, null, 8, ["modelValue", "options"]),
							createVNode(unref(StudeoSelect), {
								modelValue: unref(itemForm).destination_type,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(itemForm).destination_type = $event),
								label: "Destination type",
								"data-cms-menu-item-type-select": "",
								options: __props.destinationTypeOptions
							}, null, 8, ["modelValue", "options"]),
							unref(itemForm).destination_type === "page" ? (openBlock(), createBlock(unref(StudeoSelect), {
								key: 0,
								modelValue: unref(itemForm).page_id,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => unref(itemForm).page_id = $event),
								label: "CMS Page",
								"data-cms-menu-item-page-select": "",
								options: pageOptionsWithPlaceholder.value,
								error: unref(itemForm).errors.page_id
							}, null, 8, [
								"modelValue",
								"options",
								"error"
							])) : (openBlock(), createBlock(unref(StudeoInput), {
								key: 1,
								modelValue: unref(itemForm).url,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => unref(itemForm).url = $event),
								label: "URL",
								"data-cms-menu-item-url-input": "",
								error: unref(itemForm).errors.url
							}, null, 8, ["modelValue", "error"])),
							createVNode(unref(StudeoSelect), {
								modelValue: unref(itemForm).target,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => unref(itemForm).target = $event),
								label: "Target",
								options: __props.targetOptions
							}, null, 8, ["modelValue", "options"]),
							createVNode(unref(StudeoInput), {
								modelValue: unref(itemForm).icon,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => unref(itemForm).icon = $event),
								label: "Icon"
							}, null, 8, ["modelValue"])
						]),
						createVNode(unref(StudeoCheckbox), {
							modelValue: unref(itemForm).is_visible,
							"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => unref(itemForm).is_visible = $event),
							label: "Visible in navigation"
						}, null, 8, ["modelValue"]),
						createElementVNode("div", _hoisted_9$2, [createVNode(unref(StudeoButton), {
							variant: "ghost",
							onClick: _cache[8] || (_cache[8] = ($event) => showForm.value = false)
						}, {
							default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode(" Cancel ", -1)])]),
							_: 1
						}), createVNode(unref(StudeoButton), {
							type: "submit",
							variant: "primary",
							loading: unref(itemForm).processing,
							"data-cms-menu-item-save": ""
						}, {
							default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode(" Save item ", -1)])]),
							_: 1
						}, 8, ["loading"])])
					], 32)]),
					_: 1
				})) : createCommentVNode("", true),
				createVNode(unref(StudeoTable), { variant: "striped" }, createSlots({
					head: withCtx(() => [
						createVNode(unref(StudeoTableColumn), null, {
							default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("Label", -1)])]),
							_: 1
						}),
						createVNode(unref(StudeoTableColumn), null, {
							default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("Destination", -1)])]),
							_: 1
						}),
						createVNode(unref(StudeoTableColumn), null, {
							default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("Visibility", -1)])]),
							_: 1
						}),
						createVNode(unref(StudeoTableColumn), null, {
							default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("Actions", -1)])]),
							_: 1
						})
					]),
					default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.workspace.items, (item) => {
						return openBlock(), createBlock(unref(StudeoTableRow), {
							key: item.id,
							"data-cms-menu-item-row": String(item.id)
						}, {
							default: withCtx(() => [
								createVNode(unref(StudeoTableCell), null, {
									default: withCtx(() => [createElementVNode("span", { style: normalizeStyle({ paddingInlineStart: `${item.indent * 1.25}rem` }) }, [item.indent > 0 ? (openBlock(), createElementBlock("span", _hoisted_10$1, "└")) : createCommentVNode("", true), createTextVNode(" " + toDisplayString(item.label), 1)], 4)]),
									_: 2
								}, 1024),
								createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(item.destination), 1)]),
									_: 2
								}, 1024),
								createVNode(unref(StudeoTableCell), null, {
									default: withCtx(() => [createVNode(unref(StudeoBadge), { variant: item.is_visible ? "success" : "neutral" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(item.is_visible ? "Visible" : "Hidden"), 1)]),
										_: 2
									}, 1032, ["variant"])]),
									_: 2
								}, 1024),
								createVNode(unref(StudeoTableCell), null, {
									default: withCtx(() => [__props.canUpdate ? (openBlock(), createElementBlock("div", _hoisted_11$1, [
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "ghost",
											disabled: !item.can_move_up,
											"data-cms-menu-item-move-up": String(item.id),
											onClick: ($event) => postAction(item.id, "move-up")
										}, {
											default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode(" Up ", -1)])]),
											_: 1
										}, 8, [
											"disabled",
											"data-cms-menu-item-move-up",
											"onClick"
										]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "ghost",
											disabled: !item.can_move_down,
											"data-cms-menu-item-move-down": String(item.id),
											onClick: ($event) => postAction(item.id, "move-down")
										}, {
											default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode(" Down ", -1)])]),
											_: 1
										}, 8, [
											"disabled",
											"data-cms-menu-item-move-down",
											"onClick"
										]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "ghost",
											disabled: !item.can_indent,
											"data-cms-menu-item-indent": String(item.id),
											onClick: ($event) => postAction(item.id, "indent")
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode(" Indent ", -1)])]),
											_: 1
										}, 8, [
											"disabled",
											"data-cms-menu-item-indent",
											"onClick"
										]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "ghost",
											disabled: !item.can_outdent,
											"data-cms-menu-item-outdent": String(item.id),
											onClick: ($event) => postAction(item.id, "outdent")
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode(" Outdent ", -1)])]),
											_: 1
										}, 8, [
											"disabled",
											"data-cms-menu-item-outdent",
											"onClick"
										]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "secondary",
											"data-cms-menu-item-toggle": String(item.id),
											onClick: ($event) => postAction(item.id, "toggle")
										}, {
											default: withCtx(() => [createTextVNode(toDisplayString(item.is_visible ? "Hide" : "Show"), 1)]),
											_: 2
										}, 1032, ["data-cms-menu-item-toggle", "onClick"]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "secondary",
											"data-cms-menu-item-edit": String(item.id),
											onClick: ($event) => openEdit(item)
										}, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode(" Edit ", -1)])]),
											_: 1
										}, 8, ["data-cms-menu-item-edit", "onClick"]),
										createVNode(unref(StudeoButton), {
											size: "sm",
											variant: "danger",
											"data-cms-menu-item-delete": String(item.id),
											onClick: ($event) => deleteItem(item.id)
										}, {
											default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode(" Delete ", -1)])]),
											_: 1
										}, 8, ["data-cms-menu-item-delete", "onClick"])
									])) : createCommentVNode("", true)]),
									_: 2
								}, 1024)
							]),
							_: 2
						}, 1032, ["data-cms-menu-item-row"]);
					}), 128))]),
					_: 2
				}, [__props.workspace.items.length === 0 ? {
					name: "empty",
					fn: withCtx(() => [_cache[16] || (_cache[16] = createTextVNode(" No items in this menu yet. ", -1))]),
					key: "0"
				} : void 0]), 1024)
			]);
		};
	}
});
// resources/js/Pages/Cms/Menus.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$3 = ["content"];
var _hoisted_2$3 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_3$3 = { class: "grid gap-4 md:grid-cols-2" };
var _hoisted_4$3 = { class: "flex items-center justify-end gap-2" };
var _hoisted_5$3 = { class: "flex flex-wrap items-center gap-1" };
// resources/js/Pages/Cms/Menus.vue
var Menus_default = /* @__PURE__ */ defineComponent({
	__name: "Menus",
	props: {
		menus: {},
		selectedMenuId: {},
		workspace: {},
		targetOptions: {},
		destinationTypeOptions: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const props = __props;
		const showForm = ref(false);
		const editingMenuId = ref(null);
		const confirmDeleteId = ref(null);
		const form = useForm({
			key: "",
			name: "",
			description: "",
			max_root_items: "",
			max_depth: "2",
			is_enabled: true
		});
		const menusBaseUrl = computed(() => props.shell.routes.menusIndex ?? "/admin/cms/menus");
		const structuralLocked = computed(() => editingMenuId.value !== null && props.shell.structureFrozen);
		function selectMenu(menuId) {
			router.get(menusBaseUrl.value, { menu: menuId }, {
				preserveState: true,
				preserveScroll: true
			});
		}
		function openCreate() {
			if (!props.shell.capabilities.canCreateMenu) return;
			editingMenuId.value = null;
			form.reset();
			form.clearErrors();
			form.max_depth = "2";
			form.is_enabled = true;
			showForm.value = true;
		}
		function openEdit(menu) {
			editingMenuId.value = menu.id;
			form.clearErrors();
			form.key = menu.key;
			form.name = menu.name;
			form.description = menu.description;
			form.max_root_items = menu.max_root_items === null ? "" : String(menu.max_root_items);
			form.max_depth = String(menu.max_depth);
			form.is_enabled = menu.is_enabled;
			showForm.value = true;
		}
		function saveMenu() {
			const onSuccess = () => {
				showForm.value = false;
			};
			if (editingMenuId.value === null) {
				form.post(props.shell.routes.menusStore ?? menusBaseUrl.value, {
					preserveScroll: true,
					onSuccess
				});
				return;
			}
			form.patch(`${menusBaseUrl.value}/${editingMenuId.value}`, {
				preserveScroll: true,
				onSuccess
			});
		}
		function toggleMenu(menuId) {
			router.post(`${menusBaseUrl.value}/${menuId}/toggle`, {}, { preserveScroll: true });
		}
		function deleteMenu(menuId) {
			router.delete(`${menusBaseUrl.value}/${menuId}`, {
				preserveScroll: true,
				onSuccess: () => {
					confirmDeleteId.value = null;
				}
			});
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$3)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [
					createElementVNode("div", _hoisted_2$3, [createVNode(unref(StudeoHeading), {
						level: "1",
						size: "lg"
					}, {
						default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode(" Menus ", -1)])]),
						_: 1
					}), __props.shell.capabilities.canCreateMenu ? (openBlock(), createBlock(unref(StudeoButton), {
						key: 0,
						variant: "primary",
						"data-cms-menus-create": "",
						onClick: openCreate
					}, {
						default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode(" New menu ", -1)])]),
						_: 1
					})) : createCommentVNode("", true)]),
					__props.shell.structureFrozen ? (openBlock(), createBlock(unref(StudeoAlert), {
						key: 0,
						variant: "warning",
						"data-cms-structure-frozen-notice": ""
					}, {
						default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode(" CMS structure is frozen. Creating or deleting menu containers and modifying container keys or depth/root bounds are disabled; menu items remain editable within their configured bounds. ", -1)])]),
						_: 1
					})) : createCommentVNode("", true),
					showForm.value ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 1,
						"data-cms-menu-form": ""
					}, {
						default: withCtx(() => [createElementVNode("form", {
							class: "space-y-4",
							onSubmit: withModifiers(saveMenu, ["prevent"])
						}, [
							createElementVNode("div", _hoisted_3$3, [
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).key,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(form).key = $event),
									label: "Key",
									"data-cms-menu-key-input": "",
									disabled: structuralLocked.value,
									error: unref(form).errors.key
								}, null, 8, [
									"modelValue",
									"disabled",
									"error"
								]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).name,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(form).name = $event),
									label: "Name",
									"data-cms-menu-name-input": "",
									error: unref(form).errors.name
								}, null, 8, ["modelValue", "error"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).max_root_items,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(form).max_root_items = $event),
									type: "number",
									label: "Max root items",
									"data-cms-menu-max-root-input": "",
									disabled: structuralLocked.value
								}, null, 8, ["modelValue", "disabled"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).max_depth,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => unref(form).max_depth = $event),
									type: "number",
									label: "Max depth",
									"data-cms-menu-max-depth-input": "",
									disabled: structuralLocked.value
								}, null, 8, ["modelValue", "disabled"])
							]),
							createVNode(unref(StudeoTextarea), {
								modelValue: unref(form).description,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => unref(form).description = $event),
								label: "Description"
							}, null, 8, ["modelValue"]),
							createVNode(unref(StudeoCheckbox), {
								modelValue: unref(form).is_enabled,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => unref(form).is_enabled = $event),
								label: "Enabled"
							}, null, 8, ["modelValue"]),
							createElementVNode("div", _hoisted_4$3, [createVNode(unref(StudeoButton), {
								variant: "ghost",
								onClick: _cache[6] || (_cache[6] = ($event) => showForm.value = false)
							}, {
								default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode(" Cancel ", -1)])]),
								_: 1
							}), createVNode(unref(StudeoButton), {
								type: "submit",
								variant: "primary",
								loading: unref(form).processing,
								"data-cms-menu-save": ""
							}, {
								default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode(" Save menu ", -1)])]),
								_: 1
							}, 8, ["loading"])])
						], 32)]),
						_: 1
					})) : createCommentVNode("", true),
					createVNode(unref(StudeoTable), { variant: "striped" }, createSlots({
						head: withCtx(() => [
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("Key", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("Name", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("Bounds", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("Status", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("Actions", -1)])]),
								_: 1
							})
						]),
						default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.menus, (menu) => {
							return openBlock(), createBlock(unref(StudeoTableRow), {
								key: menu.id,
								"data-cms-menu-row": String(menu.id)
							}, {
								default: withCtx(() => [
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(menu.key), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(menu.name), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), { class: "text-xs text-(color:--studeo-color-text-muted)" }, {
										default: withCtx(() => [createTextVNode(" roots: " + toDisplayString(menu.root_item_count) + toDisplayString(menu.max_root_items !== null ? `/${menu.max_root_items}` : "") + ", depth ≤ " + toDisplayString(menu.max_depth), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createVNode(unref(StudeoBadge), { variant: menu.is_enabled ? "success" : "neutral" }, {
											default: withCtx(() => [createTextVNode(toDisplayString(menu.is_enabled ? "enabled" : "disabled"), 1)]),
											_: 2
										}, 1032, ["variant"])]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createElementVNode("div", _hoisted_5$3, [
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: __props.selectedMenuId === menu.id ? "primary" : "secondary",
												"data-cms-menu-select": String(menu.id),
												onClick: ($event) => selectMenu(menu.id)
											}, {
												default: withCtx(() => [createTextVNode(" Items (" + toDisplayString(menu.item_count) + ") ", 1)]),
												_: 2
											}, 1032, [
												"variant",
												"data-cms-menu-select",
												"onClick"
											]),
											__props.shell.capabilities.canUpdateMenu ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-menu-edit": String(menu.id),
												onClick: ($event) => openEdit(menu)
											}, {
												default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode(" Edit ", -1)])]),
												_: 1
											}, 8, ["data-cms-menu-edit", "onClick"]), createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-menu-toggle": String(menu.id),
												onClick: ($event) => toggleMenu(menu.id)
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(menu.is_enabled ? "Disable" : "Enable"), 1)]),
												_: 2
											}, 1032, ["data-cms-menu-toggle", "onClick"])], 64)) : createCommentVNode("", true),
											__props.shell.capabilities.canDeleteMenu ? (openBlock(), createElementBlock(Fragment, { key: 1 }, [confirmDeleteId.value !== menu.id ? (openBlock(), createBlock(unref(StudeoButton), {
												key: 0,
												size: "sm",
												variant: "danger",
												"data-cms-menu-delete": String(menu.id),
												onClick: ($event) => confirmDeleteId.value = menu.id
											}, {
												default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode(" Delete ", -1)])]),
												_: 1
											}, 8, ["data-cms-menu-delete", "onClick"])) : (openBlock(), createBlock(unref(StudeoButton), {
												key: 1,
												size: "sm",
												variant: "danger",
												"data-cms-menu-confirm-delete": String(menu.id),
												onClick: ($event) => deleteMenu(menu.id)
											}, {
												default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode(" Confirm ", -1)])]),
												_: 1
											}, 8, ["data-cms-menu-confirm-delete", "onClick"]))], 64)) : createCommentVNode("", true)
										])]),
										_: 2
									}, 1024)
								]),
								_: 2
							}, 1032, ["data-cms-menu-row"]);
						}), 128))]),
						_: 2
					}, [__props.menus.length === 0 ? {
						name: "empty",
						fn: withCtx(() => [_cache[17] || (_cache[17] = createTextVNode(" No navigation menus created yet. ", -1))]),
						key: "0"
					} : void 0]), 1024),
					__props.workspace !== null ? (openBlock(), createBlock(CmsMenuItemsPanel_default, {
						key: 2,
						workspace: __props.workspace,
						"base-url": menusBaseUrl.value,
						"can-update": __props.shell.capabilities.canUpdateMenu,
						"target-options": __props.targetOptions,
						"destination-type-options": __props.destinationTypeOptions
					}, null, 8, [
						"workspace",
						"base-url",
						"can-update",
						"target-options",
						"destination-type-options"
					])) : createCommentVNode("", true)
				]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/Pages/Cms/PageEditor.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$2 = ["content"];
var _hoisted_2$2 = {
	"data-cms-page-visual-editor": "",
	class: "space-y-6"
};
var _hoisted_3$2 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_4$2 = { class: "space-y-1" };
var _hoisted_5$2 = { class: "flex items-center gap-2 text-sm text-(color:--studeo-color-text-muted)" };
var _hoisted_6$1 = { class: "font-mono" };
var _hoisted_7$1 = { class: "flex flex-wrap items-center justify-between gap-3 text-sm" };
var _hoisted_8$1 = { class: "ml-1 font-mono" };
var _hoisted_9$1 = { class: "flex items-center gap-2" };
// resources/js/Pages/Cms/PageEditor.vue
var PageEditor_default = /* @__PURE__ */ defineComponent({
	__name: "PageEditor",
	props: {
		page: {},
		pageTitle: {},
		pageUriPath: {},
		pageStatus: {},
		seoPreview: {},
		contentAuthorized: { type: Boolean },
		editor: {},
		backUrl: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const existingRenderers = useContentRenderers();
		provide(CONTENT_RENDERERS_KEY, {
			...existingRenderers,
			blocks: {
				timeline: CmsTimelineBlock_default,
				...existingRenderers.blocks
			},
			blockEditors: {
				timeline: CmsTimelineEditor_default,
				...existingRenderers.blockEditors
			}
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$2)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [createElementVNode("div", _hoisted_2$2, [
					createElementVNode("div", _hoisted_3$2, [createElementVNode("div", _hoisted_4$2, [createVNode(unref(StudeoHeading), {
						level: "1",
						size: "lg"
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(__props.pageTitle), 1)]),
						_: 1
					}), createElementVNode("div", _hoisted_5$2, [createElementVNode("span", _hoisted_6$1, toDisplayString(__props.pageUriPath), 1), createVNode(unref(StudeoBadge), { variant: __props.pageStatus === "published" ? "success" : "neutral" }, {
						default: withCtx(() => [createTextVNode(toDisplayString(__props.pageStatus), 1)]),
						_: 1
					}, 8, ["variant"])])]), createVNode(unref(Link), {
						href: __props.backUrl,
						"data-cms-back-to-pages": "",
						class: "inline-flex h-9 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-3 text-sm font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
					}, {
						default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode(" Back to pages ", -1)])]),
						_: 1
					}, 8, ["href"])]),
					__props.seoPreview !== null ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 0,
						"data-cms-page-seo-summary": ""
					}, {
						default: withCtx(() => [createElementVNode("div", _hoisted_7$1, [createElementVNode("div", null, [_cache[1] || (_cache[1] = createElementVNode("span", { class: "font-medium" }, "Canonical:", -1)), createElementVNode("span", _hoisted_8$1, toDisplayString(__props.seoPreview.canonical_url), 1)]), createElementVNode("div", _hoisted_9$1, [createVNode(unref(StudeoBadge), { variant: __props.seoPreview.is_public ? "success" : "warning" }, {
							default: withCtx(() => [createTextVNode(toDisplayString(__props.seoPreview.robots), 1)]),
							_: 1
						}, 8, ["variant"]), __props.seoPreview.has_json_ld ? (openBlock(), createBlock(unref(StudeoBadge), {
							key: 0,
							variant: "accent"
						}, {
							default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode(" JSON-LD active ", -1)])]),
							_: 1
						})) : createCommentVNode("", true)])])]),
						_: 1
					})) : createCommentVNode("", true),
					!__props.contentAuthorized || __props.editor === null ? (openBlock(), createBlock(unref(StudeoAlert), {
						key: 1,
						variant: "danger",
						"data-cms-content-unauthorized": ""
					}, {
						default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode(" You are not authorized to view or edit the content document for this page. ", -1)])]),
						_: 1
					})) : (openBlock(), createBlock(unref(ContentDocument), {
						key: 2,
						document: __props.editor.document,
						editable: __props.editor.editable,
						"has-draft": Boolean(__props.editor.has_draft),
						"has-published": Boolean(__props.editor.has_published),
						"section-policies": __props.editor.section_policies,
						"editable-fields": __props.editor.editable_fields,
						abilities: __props.editor.abilities,
						endpoints: __props.editor.endpoints,
						presets: __props.editor.presets,
						"block-types": __props.editor.block_types,
						"embeds-enabled": Boolean(__props.editor.embeds_enabled),
						"hide-empty-article-controls": Boolean(__props.editor.hide_empty_article_controls),
						"hide-empty-section-controls": Boolean(__props.editor.hide_empty_section_controls),
						"upload-max-kb": __props.editor.upload_max_kb,
						"list-max-depth": __props.editor.list_max_depth,
						class: "space-y-8"
					}, null, 8, [
						"document",
						"editable",
						"has-draft",
						"has-published",
						"section-policies",
						"editable-fields",
						"abilities",
						"endpoints",
						"presets",
						"block-types",
						"embeds-enabled",
						"hide-empty-article-controls",
						"hide-empty-section-controls",
						"upload-max-kb",
						"list-max-depth"
					]))
				])]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/Pages/Cms/Pages.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$1 = ["content"];
var _hoisted_2$1 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_3$1 = { class: "flex flex-wrap items-center gap-3" };
var _hoisted_4$1 = { class: "w-48" };
var _hoisted_5$1 = { class: "grid gap-4 md:grid-cols-2" };
var _hoisted_6 = { class: "flex flex-wrap items-center gap-6" };
var _hoisted_7 = { class: "grid gap-4 border-t border-(color:--studeo-color-border) pt-4 md:grid-cols-2" };
var _hoisted_8 = { class: "space-y-3" };
var _hoisted_9 = { class: "flex items-center justify-end gap-2" };
var _hoisted_10 = { class: "space-y-2 text-sm" };
var _hoisted_11 = { class: "flex flex-wrap items-center justify-between gap-2" };
var _hoisted_12 = { class: "flex items-center gap-2" };
var _hoisted_13 = { class: "font-medium" };
var _hoisted_14 = { class: "text-(color:--studeo-color-text-muted)" };
var _hoisted_15 = { class: "font-mono text-xs text-(color:--studeo-color-text-muted)" };
var _hoisted_16 = {
	key: 0,
	class: "mr-1 text-(color:--studeo-color-text-muted)"
};
var _hoisted_17 = { class: "flex flex-wrap items-center gap-1" };
// resources/js/Pages/Cms/Pages.vue
var Pages_default = /* @__PURE__ */ defineComponent({
	__name: "Pages",
	props: {
		rows: {},
		parentOptions: {},
		blueprintOptions: {},
		statusOptions: {},
		visibilityOptions: {},
		statusFilter: {},
		selectedSeoPreview: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const props = __props;
		const showForm = ref(false);
		const editingPageId = ref(null);
		const confirmDeleteId = ref(null);
		const seoPreview = ref(props.selectedSeoPreview);
		const filterValue = ref(props.statusFilter);
		const form = useForm({
			title: "",
			slug: "",
			parent_id: "",
			is_home: false,
			subtitle: "",
			template: "",
			blueprint_key: "",
			status: "draft",
			visibility: "public",
			access_policy_key: "",
			unauthorized_redirect: "",
			is_in_sitemap: true,
			published_at: "",
			unpublished_at: "",
			seo_title: "",
			seo_description: "",
			seo_robots: "",
			og_image_url: "",
			og_image_alt: ""
		});
		const statusFilterOptions = computed(() => [{
			value: "",
			label: "All statuses"
		}, ...props.statusOptions]);
		const parentSelectOptions = computed(() => [{
			value: "",
			label: "Top level (no parent)"
		}, ...props.parentOptions.filter((option) => option.value !== String(editingPageId.value ?? ""))]);
		const blueprintSelectOptions = computed(() => [{
			value: "",
			label: "None"
		}, ...props.blueprintOptions]);
		const structuralLocked = computed(() => editingPageId.value !== null && props.shell.structureFrozen);
		function applyFilter(nextStatus) {
			filterValue.value = nextStatus;
			router.get(props.shell.routes.pagesIndex, nextStatus === "" ? {} : { status: nextStatus }, {
				preserveState: true,
				preserveScroll: true
			});
		}
		function openCreate() {
			if (!props.shell.capabilities.canCreatePage) return;
			editingPageId.value = null;
			form.reset();
			form.clearErrors();
			form.status = "draft";
			form.visibility = "public";
			form.is_in_sitemap = true;
			showForm.value = true;
		}
		function openEdit(row) {
			editingPageId.value = row.id;
			form.clearErrors();
			form.title = row.title;
			form.slug = row.slug;
			form.parent_id = row.parent_id === null ? "" : String(row.parent_id);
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
		function savePage() {
			const onSuccess = () => {
				showForm.value = false;
			};
			if (editingPageId.value === null) {
				form.post(props.shell.routes.pagesStore, {
					preserveScroll: true,
					onSuccess
				});
				return;
			}
			form.patch(`${props.shell.routes.pagesIndex}/${editingPageId.value}`, {
				preserveScroll: true,
				onSuccess
			});
		}
		function postRowAction(pageId, action) {
			router.post(`${props.shell.routes.pagesIndex}/${pageId}/${action}`, {}, { preserveScroll: true });
		}
		function deletePage(pageId) {
			router.delete(`${props.shell.routes.pagesIndex}/${pageId}`, {
				preserveScroll: true,
				onSuccess: () => {
					confirmDeleteId.value = null;
				}
			});
		}
		async function loadSeoPreview(pageId) {
			const response = await fetch(`${props.shell.routes.pagesIndex}/${pageId}/seo-preview`, {
				headers: { Accept: "application/json" },
				credentials: "same-origin"
			});
			if (!response.ok) return;
			const body = await response.json();
			seoPreview.value = body.seoPreview;
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1$1)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [
					createElementVNode("div", _hoisted_2$1, [createVNode(unref(StudeoHeading), {
						level: "1",
						size: "lg"
					}, {
						default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode(" Pages ", -1)])]),
						_: 1
					}), createElementVNode("div", _hoisted_3$1, [createElementVNode("div", _hoisted_4$1, [createVNode(unref(StudeoSelect), {
						"model-value": filterValue.value,
						options: statusFilterOptions.value,
						"data-cms-pages-status-filter": "",
						"onUpdate:modelValue": applyFilter
					}, null, 8, ["model-value", "options"])]), __props.shell.capabilities.canCreatePage ? (openBlock(), createBlock(unref(StudeoButton), {
						key: 0,
						variant: "primary",
						"data-cms-pages-create": "",
						onClick: openCreate
					}, {
						default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode(" New page ", -1)])]),
						_: 1
					})) : createCommentVNode("", true)])]),
					__props.shell.structureFrozen ? (openBlock(), createBlock(unref(StudeoAlert), {
						key: 0,
						variant: "warning",
						"data-cms-structure-frozen-notice": ""
					}, {
						default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode(" CMS structure is frozen. Creating or deleting pages and editing structural metadata are disabled; sibling page reordering, copy editing, publishing, and SEO metadata remain enabled. ", -1)])]),
						_: 1
					})) : createCommentVNode("", true),
					showForm.value ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 1,
						"data-cms-page-form": ""
					}, {
						default: withCtx(() => [createElementVNode("form", {
							class: "space-y-4",
							onSubmit: withModifiers(savePage, ["prevent"])
						}, [
							createVNode(unref(StudeoHeading), {
								level: "2",
								size: "md"
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(editingPageId.value === null ? "Create page" : "Edit page"), 1)]),
								_: 1
							}),
							createElementVNode("div", _hoisted_5$1, [
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).title,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(form).title = $event),
									label: "Title",
									"data-cms-page-title-input": "",
									error: unref(form).errors.title
								}, null, 8, ["modelValue", "error"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).slug,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(form).slug = $event),
									label: "Slug",
									"data-cms-page-slug-input": "",
									disabled: structuralLocked.value,
									error: unref(form).errors.slug
								}, null, 8, [
									"modelValue",
									"disabled",
									"error"
								]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).parent_id,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(form).parent_id = $event),
									label: "Parent page",
									"data-cms-page-parent-select": "",
									options: parentSelectOptions.value,
									disabled: structuralLocked.value
								}, null, 8, [
									"modelValue",
									"options",
									"disabled"
								]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).template,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => unref(form).template = $event),
									label: "Template",
									"data-cms-page-template-input": "",
									disabled: structuralLocked.value
								}, null, 8, ["modelValue", "disabled"]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).blueprint_key,
									"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => unref(form).blueprint_key = $event),
									label: "Blueprint",
									"data-cms-page-blueprint-select": "",
									options: blueprintSelectOptions.value,
									disabled: structuralLocked.value
								}, null, 8, [
									"modelValue",
									"options",
									"disabled"
								]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).status,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => unref(form).status = $event),
									label: "Status",
									options: __props.statusOptions
								}, null, 8, ["modelValue", "options"]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).visibility,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => unref(form).visibility = $event),
									label: "Visibility",
									options: __props.visibilityOptions
								}, null, 8, ["modelValue", "options"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).subtitle,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => unref(form).subtitle = $event),
									label: "Subtitle"
								}, null, 8, ["modelValue"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).access_policy_key,
									"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => unref(form).access_policy_key = $event),
									label: "Access policy key"
								}, null, 8, ["modelValue"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).unauthorized_redirect,
									"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => unref(form).unauthorized_redirect = $event),
									label: "Unauthorized redirect"
								}, null, 8, ["modelValue"]),
								createVNode(unref(StudeoField), { label: "Published at" }, {
									default: withCtx(() => [withDirectives(createElementVNode("input", {
										"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => unref(form).published_at = $event),
										type: "datetime-local",
										class: "h-9 w-full rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) bg-(color:--studeo-color-field) px-3 text-sm text-(color:--studeo-color-text)"
									}, null, 512), [[vModelText, unref(form).published_at]])]),
									_: 1
								}),
								createVNode(unref(StudeoField), { label: "Unpublished at" }, {
									default: withCtx(() => [withDirectives(createElementVNode("input", {
										"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => unref(form).unpublished_at = $event),
										type: "datetime-local",
										class: "h-9 w-full rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) bg-(color:--studeo-color-field) px-3 text-sm text-(color:--studeo-color-text)"
									}, null, 512), [[vModelText, unref(form).unpublished_at]])]),
									_: 1
								})
							]),
							createElementVNode("div", _hoisted_6, [createVNode(unref(StudeoCheckbox), {
								modelValue: unref(form).is_home,
								"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => unref(form).is_home = $event),
								label: "Home page",
								"data-cms-page-home-checkbox": "",
								disabled: structuralLocked.value
							}, null, 8, ["modelValue", "disabled"]), createVNode(unref(StudeoCheckbox), {
								modelValue: unref(form).is_in_sitemap,
								"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => unref(form).is_in_sitemap = $event),
								label: "Include in sitemap"
							}, null, 8, ["modelValue"])]),
							createElementVNode("div", _hoisted_7, [
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).seo_title,
									"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => unref(form).seo_title = $event),
									label: "SEO title",
									"data-cms-page-seo-title-input": ""
								}, null, 8, ["modelValue"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).seo_robots,
									"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => unref(form).seo_robots = $event),
									label: "SEO robots"
								}, null, 8, ["modelValue"]),
								createVNode(unref(StudeoTextarea), {
									modelValue: unref(form).seo_description,
									"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => unref(form).seo_description = $event),
									label: "SEO description",
									"data-cms-page-seo-description-input": ""
								}, null, 8, ["modelValue"]),
								createElementVNode("div", _hoisted_8, [createVNode(unref(StudeoInput), {
									modelValue: unref(form).og_image_url,
									"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => unref(form).og_image_url = $event),
									label: "OG image URL"
								}, null, 8, ["modelValue"]), createVNode(unref(StudeoInput), {
									modelValue: unref(form).og_image_alt,
									"onUpdate:modelValue": _cache[18] || (_cache[18] = ($event) => unref(form).og_image_alt = $event),
									label: "OG image alt text"
								}, null, 8, ["modelValue"])])
							]),
							createElementVNode("div", _hoisted_9, [createVNode(unref(StudeoButton), {
								variant: "ghost",
								onClick: _cache[19] || (_cache[19] = ($event) => showForm.value = false)
							}, {
								default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode(" Cancel ", -1)])]),
								_: 1
							}), createVNode(unref(StudeoButton), {
								type: "submit",
								variant: "primary",
								loading: unref(form).processing,
								"data-cms-page-save": ""
							}, {
								default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode(" Save page ", -1)])]),
								_: 1
							}, 8, ["loading"])])
						], 32)]),
						_: 1
					})) : createCommentVNode("", true),
					seoPreview.value !== null ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 2,
						"data-cms-seo-preview": ""
					}, {
						default: withCtx(() => [createElementVNode("div", _hoisted_10, [
							createElementVNode("div", _hoisted_11, [createVNode(unref(StudeoHeading), {
								level: "2",
								size: "sm"
							}, {
								default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode(" SEO preview ", -1)])]),
								_: 1
							}), createElementVNode("div", _hoisted_12, [createVNode(unref(StudeoBadge), { variant: seoPreview.value.is_public ? "success" : "warning" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(seoPreview.value.robots), 1)]),
								_: 1
							}, 8, ["variant"]), seoPreview.value.has_json_ld ? (openBlock(), createBlock(unref(StudeoBadge), {
								key: 0,
								variant: "accent"
							}, {
								default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode(" JSON-LD ", -1)])]),
								_: 1
							})) : createCommentVNode("", true)])]),
							createElementVNode("p", _hoisted_13, toDisplayString(seoPreview.value.title), 1),
							createElementVNode("p", _hoisted_14, toDisplayString(seoPreview.value.description), 1),
							createElementVNode("p", _hoisted_15, toDisplayString(seoPreview.value.canonical_url), 1)
						])]),
						_: 1
					})) : createCommentVNode("", true),
					createVNode(unref(StudeoTable), { variant: "striped" }, createSlots({
						head: withCtx(() => [
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("Title", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("Path", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("Status", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("Visibility", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("Actions", -1)])]),
								_: 1
							})
						]),
						default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.rows, (row) => {
							return openBlock(), createBlock(unref(StudeoTableRow), {
								key: row.id,
								"data-cms-page-row": String(row.id)
							}, {
								default: withCtx(() => [
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createElementVNode("span", { style: normalizeStyle({ paddingInlineStart: `${row.depth * 1.25}rem` }) }, [row.depth > 0 ? (openBlock(), createElementBlock("span", _hoisted_16, "└")) : createCommentVNode("", true), createTextVNode(" " + toDisplayString(row.title), 1)], 4), row.is_home ? (openBlock(), createBlock(unref(StudeoBadge), {
											key: 0,
											variant: "accent",
											size: "sm",
											class: "ml-2"
										}, {
											default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode(" Home ", -1)])]),
											_: 1
										})) : createCommentVNode("", true)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.uri_path), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createVNode(unref(StudeoBadge), { variant: row.status === "published" ? "success" : "neutral" }, {
											default: withCtx(() => [createTextVNode(toDisplayString(row.status), 1)]),
											_: 2
										}, 1032, ["variant"])]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.visibility), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createElementVNode("div", _hoisted_17, [
											__props.shell.capabilities.canUpdatePage ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
												createVNode(unref(StudeoButton), {
													size: "sm",
													variant: "ghost",
													disabled: !row.can_move_up,
													"data-cms-page-move-up": String(row.id),
													onClick: ($event) => postRowAction(row.id, "move-up")
												}, {
													default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode(" Up ", -1)])]),
													_: 1
												}, 8, [
													"disabled",
													"data-cms-page-move-up",
													"onClick"
												]),
												createVNode(unref(StudeoButton), {
													size: "sm",
													variant: "ghost",
													disabled: !row.can_move_down,
													"data-cms-page-move-down": String(row.id),
													onClick: ($event) => postRowAction(row.id, "move-down")
												}, {
													default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode(" Down ", -1)])]),
													_: 1
												}, 8, [
													"disabled",
													"data-cms-page-move-down",
													"onClick"
												]),
												createVNode(unref(StudeoButton), {
													size: "sm",
													variant: "secondary",
													"data-cms-page-edit": String(row.id),
													onClick: ($event) => openEdit(row)
												}, {
													default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode(" Edit ", -1)])]),
													_: 1
												}, 8, ["data-cms-page-edit", "onClick"]),
												createVNode(unref(Link), {
													href: `${__props.shell.routes.pagesIndex}/${row.id}/edit`,
													"data-cms-page-visual-edit": String(row.id),
													class: "inline-flex h-7 items-center rounded-(--studeo-radius-control) border border-(color:--studeo-color-border-strong) px-2 text-xs font-medium text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)"
												}, {
													default: withCtx(() => [..._cache[37] || (_cache[37] = [createTextVNode(" Visual edit ", -1)])]),
													_: 1
												}, 8, ["href", "data-cms-page-visual-edit"])
											], 64)) : createCommentVNode("", true),
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "ghost",
												"data-cms-page-seo": String(row.id),
												onClick: ($event) => loadSeoPreview(row.id)
											}, {
												default: withCtx(() => [..._cache[38] || (_cache[38] = [createTextVNode(" SEO ", -1)])]),
												_: 1
											}, 8, ["data-cms-page-seo", "onClick"]),
											__props.shell.capabilities.canPublishPage ? (openBlock(), createElementBlock(Fragment, { key: 1 }, [row.status !== "published" ? (openBlock(), createBlock(unref(StudeoButton), {
												key: 0,
												size: "sm",
												variant: "secondary",
												"data-cms-page-publish": String(row.id),
												onClick: ($event) => postRowAction(row.id, "publish")
											}, {
												default: withCtx(() => [..._cache[39] || (_cache[39] = [createTextVNode(" Publish ", -1)])]),
												_: 1
											}, 8, ["data-cms-page-publish", "onClick"])) : (openBlock(), createBlock(unref(StudeoButton), {
												key: 1,
												size: "sm",
												variant: "secondary",
												"data-cms-page-unpublish": String(row.id),
												onClick: ($event) => postRowAction(row.id, "unpublish")
											}, {
												default: withCtx(() => [..._cache[40] || (_cache[40] = [createTextVNode(" Unpublish ", -1)])]),
												_: 1
											}, 8, ["data-cms-page-unpublish", "onClick"]))], 64)) : createCommentVNode("", true),
											__props.shell.capabilities.canDeletePage ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [confirmDeleteId.value !== row.id ? (openBlock(), createBlock(unref(StudeoButton), {
												key: 0,
												size: "sm",
												variant: "danger",
												"data-cms-page-delete": String(row.id),
												onClick: ($event) => confirmDeleteId.value = row.id
											}, {
												default: withCtx(() => [..._cache[41] || (_cache[41] = [createTextVNode(" Delete ", -1)])]),
												_: 1
											}, 8, ["data-cms-page-delete", "onClick"])) : (openBlock(), createBlock(unref(StudeoButton), {
												key: 1,
												size: "sm",
												variant: "danger",
												"data-cms-page-confirm-delete": String(row.id),
												onClick: ($event) => deletePage(row.id)
											}, {
												default: withCtx(() => [..._cache[42] || (_cache[42] = [createTextVNode(" Confirm ", -1)])]),
												_: 1
											}, 8, ["data-cms-page-confirm-delete", "onClick"]))], 64)) : createCommentVNode("", true)
										])]),
										_: 2
									}, 1024)
								]),
								_: 2
							}, 1032, ["data-cms-page-row"]);
						}), 128))]),
						_: 2
					}, [__props.rows.length === 0 ? {
						name: "empty",
						fn: withCtx(() => [_cache[32] || (_cache[32] = createTextVNode(" No pages found. ", -1))]),
						key: "0"
					} : void 0]), 1024)
				]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/Pages/Cms/Redirects.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = ["content"];
var _hoisted_2 = { class: "flex flex-wrap items-center justify-between gap-4" };
var _hoisted_3 = { class: "grid gap-4 md:grid-cols-3" };
var _hoisted_4 = { class: "flex items-center justify-end gap-2" };
var _hoisted_5 = {
	key: 0,
	class: "flex flex-wrap items-center gap-1"
};
// resources/js/Pages/Cms/Redirects.vue
var Redirects_default = /* @__PURE__ */ defineComponent({
	__name: "Redirects",
	props: {
		rows: {},
		shell: {},
		title: {},
		robots: {}
	},
	setup(__props) {
		const props = __props;
		const showForm = ref(false);
		const editingRedirectId = ref(null);
		const confirmDeleteId = ref(null);
		const form = useForm({
			source_path: "",
			target_url: "",
			status_code: "301",
			is_active: true
		});
		const statusCodeOptions = [{
			value: "301",
			label: "301 (Permanent)"
		}, {
			value: "302",
			label: "302 (Temporary)"
		}];
		function openCreate() {
			if (!props.shell.capabilities.canManageRedirects) return;
			editingRedirectId.value = null;
			form.reset();
			form.clearErrors();
			form.status_code = "301";
			form.is_active = true;
			showForm.value = true;
		}
		function openEdit(row) {
			editingRedirectId.value = row.id;
			form.clearErrors();
			form.source_path = row.source_path;
			form.target_url = row.target_url;
			form.status_code = String(row.status_code);
			form.is_active = row.is_active;
			showForm.value = true;
		}
		function saveRedirect() {
			const onSuccess = () => {
				showForm.value = false;
			};
			if (editingRedirectId.value === null) {
				form.post(props.shell.routes.redirectsStore, {
					preserveScroll: true,
					onSuccess
				});
				return;
			}
			form.patch(`${props.shell.routes.redirectsIndex}/${editingRedirectId.value}`, {
				preserveScroll: true,
				onSuccess
			});
		}
		function toggleRedirect(redirectId) {
			router.post(`${props.shell.routes.redirectsIndex}/${redirectId}/toggle`, {}, { preserveScroll: true });
		}
		function deleteRedirect(redirectId) {
			router.delete(`${props.shell.routes.redirectsIndex}/${redirectId}`, {
				preserveScroll: true,
				onSuccess: () => {
					confirmDeleteId.value = null;
				}
			});
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock(Fragment, null, [createVNode(unref(Head), { title: __props.title }, {
				default: withCtx(() => [createElementVNode("meta", {
					"head-key": "robots",
					name: "robots",
					content: __props.robots
				}, null, 8, _hoisted_1)]),
				_: 1
			}, 8, ["title"]), createVNode(CmsAdminLayout_default, { shell: __props.shell }, {
				default: withCtx(() => [
					createElementVNode("div", _hoisted_2, [createVNode(unref(StudeoHeading), {
						level: "1",
						size: "lg"
					}, {
						default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode(" Redirects ", -1)])]),
						_: 1
					}), __props.shell.capabilities.canManageRedirects ? (openBlock(), createBlock(unref(StudeoButton), {
						key: 0,
						variant: "primary",
						"data-cms-redirects-create": "",
						onClick: openCreate
					}, {
						default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode(" New redirect ", -1)])]),
						_: 1
					})) : createCommentVNode("", true)]),
					showForm.value ? (openBlock(), createBlock(unref(StudeoCard), {
						key: 0,
						"data-cms-redirect-form": ""
					}, {
						default: withCtx(() => [createElementVNode("form", {
							class: "space-y-4",
							onSubmit: withModifiers(saveRedirect, ["prevent"])
						}, [
							createElementVNode("div", _hoisted_3, [
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).source_path,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(form).source_path = $event),
									label: "Source path",
									"data-cms-redirect-source-input": "",
									error: unref(form).errors.source_path
								}, null, 8, ["modelValue", "error"]),
								createVNode(unref(StudeoInput), {
									modelValue: unref(form).target_url,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(form).target_url = $event),
									label: "Target URL",
									"data-cms-redirect-target-input": "",
									error: unref(form).errors.target_url
								}, null, 8, ["modelValue", "error"]),
								createVNode(unref(StudeoSelect), {
									modelValue: unref(form).status_code,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(form).status_code = $event),
									label: "Status code",
									"data-cms-redirect-code-select": "",
									options: statusCodeOptions
								}, null, 8, ["modelValue"])
							]),
							createVNode(unref(StudeoCheckbox), {
								modelValue: unref(form).is_active,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => unref(form).is_active = $event),
								label: "Active"
							}, null, 8, ["modelValue"]),
							createElementVNode("div", _hoisted_4, [createVNode(unref(StudeoButton), {
								variant: "ghost",
								onClick: _cache[4] || (_cache[4] = ($event) => showForm.value = false)
							}, {
								default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode(" Cancel ", -1)])]),
								_: 1
							}), createVNode(unref(StudeoButton), {
								type: "submit",
								variant: "primary",
								loading: unref(form).processing,
								"data-cms-redirect-save": ""
							}, {
								default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode(" Save redirect ", -1)])]),
								_: 1
							}, 8, ["loading"])])
						], 32)]),
						_: 1
					})) : createCommentVNode("", true),
					createVNode(unref(StudeoTable), { variant: "striped" }, createSlots({
						head: withCtx(() => [
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("Source", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("Target", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("Code", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("Hits", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("Status", -1)])]),
								_: 1
							}),
							createVNode(unref(StudeoTableColumn), null, {
								default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("Actions", -1)])]),
								_: 1
							})
						]),
						default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(__props.rows, (row) => {
							return openBlock(), createBlock(unref(StudeoTableRow), {
								key: row.id,
								"data-cms-redirect-row": String(row.id)
							}, {
								default: withCtx(() => [
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(" /" + toDisplayString(row.source_path), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), { class: "font-mono text-xs" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.target_url), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status_code), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.hits), 1)]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [createVNode(unref(StudeoBadge), { variant: row.is_active ? "success" : "neutral" }, {
											default: withCtx(() => [createTextVNode(toDisplayString(row.is_active ? "active" : "inactive"), 1)]),
											_: 2
										}, 1032, ["variant"])]),
										_: 2
									}, 1024),
									createVNode(unref(StudeoTableCell), null, {
										default: withCtx(() => [__props.shell.capabilities.canManageRedirects ? (openBlock(), createElementBlock("div", _hoisted_5, [
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-redirect-edit": String(row.id),
												onClick: ($event) => openEdit(row)
											}, {
												default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode(" Edit ", -1)])]),
												_: 1
											}, 8, ["data-cms-redirect-edit", "onClick"]),
											createVNode(unref(StudeoButton), {
												size: "sm",
												variant: "secondary",
												"data-cms-redirect-toggle": String(row.id),
												onClick: ($event) => toggleRedirect(row.id)
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(row.is_active ? "Deactivate" : "Activate"), 1)]),
												_: 2
											}, 1032, ["data-cms-redirect-toggle", "onClick"]),
											confirmDeleteId.value !== row.id ? (openBlock(), createBlock(unref(StudeoButton), {
												key: 0,
												size: "sm",
												variant: "danger",
												"data-cms-redirect-delete": String(row.id),
												onClick: ($event) => confirmDeleteId.value = row.id
											}, {
												default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode(" Delete ", -1)])]),
												_: 1
											}, 8, ["data-cms-redirect-delete", "onClick"])) : (openBlock(), createBlock(unref(StudeoButton), {
												key: 1,
												size: "sm",
												variant: "danger",
												"data-cms-redirect-confirm-delete": String(row.id),
												onClick: ($event) => deleteRedirect(row.id)
											}, {
												default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode(" Confirm ", -1)])]),
												_: 1
											}, 8, ["data-cms-redirect-confirm-delete", "onClick"]))
										])) : createCommentVNode("", true)]),
										_: 2
									}, 1024)
								]),
								_: 2
							}, 1032, ["data-cms-redirect-row"]);
						}), 128))]),
						_: 2
					}, [__props.rows.length === 0 ? {
						name: "empty",
						fn: withCtx(() => [_cache[15] || (_cache[15] = createTextVNode(" No redirects configured. ", -1))]),
						key: "0"
					} : void 0]), 1024)
				]),
				_: 1
			}, 8, ["shell"])], 64);
		};
	}
});
// resources/js/index.ts
var cmsPages = {
	Pages: Pages_default,
	PageEditor: PageEditor_default,
	Fragments: Fragments_default,
	FragmentEditor: FragmentEditor_default,
	Redirects: Redirects_default,
	Menus: Menus_default,
	Gallery: Gallery_default
};
function resolveCmsPage(name, prefix = "Cms/") {
	const normalizedPrefix = prefix.endsWith("/") ? prefix : `${prefix}/`;
	const page = cmsPages[name.startsWith(normalizedPrefix) ? name.slice(normalizedPrefix.length) : name];
	if (page === void 0) throw new Error(`Unknown CMS page [${name}].`);
	return page;
}
var cmsContentRenderers = {
	blocks: { timeline: CmsTimelineBlock_default },
	blockEditors: { timeline: CmsTimelineEditor_default }
};
export { CmsAdminLayout_default as CmsAdminLayout, CmsMenuItemsPanel_default as CmsMenuItemsPanel, CmsTimelineBlock_default as CmsTimelineBlock, CmsTimelineEditor_default as CmsTimelineEditor, FragmentEditor_default as FragmentEditor, Fragments_default as Fragments, Gallery_default as Gallery, Menus_default as Menus, PageEditor_default as PageEditor, Pages_default as Pages, Redirects_default as Redirects, clampLength, cmsContentRenderers, cmsPages, formatPercent, normalizeEmphasis, normalizeTimelinePayload, resolveCmsPage };

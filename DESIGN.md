# Design

Design principles and architectural boundaries for `studeo/cms-inertia-vue`.

## Core principles

1. **Thin adapter over core actions and queries**: All CMS persistence, authorization, SEO generation, hierarchy checks, and menu bounds execute inside `studeo/cms` and `studeo/content-inertia-vue`. Controllers and Vue pages project scalar arrays and invoke core actions without duplicating domain rules.
2. **Host-owned frontend runtime (Option `P1`)**: `@studeo/cms-inertia-vue` never bundles `vue`, `@inertiajs/vue3`, `@studeo/vue-ui`, or `@studeo/content-inertia-vue`. Host applications resolve those peer packages cleanly through Vite aliases so `provide`/`inject` context keys (such as `CONTENT_RENDERERS_KEY`) share one singleton across content and CMS layers.
3. **Fail-closed route and actor boundaries**: `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsMenusEnabled` runs ahead of `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsAuthorized` on menu routes so disabled menus return `404` even to unauthenticated callers. Visual editors delegate document authorization cleanly via `Studeo\ContentInertiaVue\Support\ContentEditorProps` and `Studeo\Cms\Services\CmsContentBridge`.
4. **Configurable visual-editor delegation**: `cms-inertia-vue.page_editor_component` and `cms-inertia-vue.fragment_editor_component` allow host applications to replace the Inertia wrapper component while retaining centralized authorization, SEO summary props, and `ContentDocument` editor payload resolution.
5. **Opt-out navigation & freeze preservation**: Navigation menus obey `cms.menus.enabled`, while `cms.structure.frozen` locks container structure across Pages, Fragments, and Menus without blocking sibling page reordering via `Studeo\Cms\Actions\ReorderPagesAction`.

# Specification

Observable behavior of `studeo/cms-inertia-vue`. Public classes and commands are listed in [API.md](API.md).

## Timeline widget renderer and drawer editor

When `cms.widgets.timeline.enabled` and `cms-inertia-vue.widgets.timeline.enabled` are both `true`, `CmsTimelineBlock` renders `'timeline'` blocks publicly and `CmsTimelineEditor` supplies the custom block editor inside `studeo/content-inertia-vue`'s `ContentInspectorDrawer` via `CONTENT_RENDERERS_KEY`.

- `CmsTimelineBlock` renders clean semantic markup (`<section>`, `<table>`, `role="progressbar"`) using CSS custom properties `--start` and `--length`, clamping bars so `start_pct + length_pct` never exceeds the track width and distinguishing `normal` vs `critical` emphasis (`data-cms-timeline-emphasis`) with zero editor chrome.
- `CmsTimelineEditor` emits normalized `update:modelValue` payloads for `title`, `subtitle`, `first_column_label`, columns, and ordered rows (`label`, `start_pct`, `length_pct`, `emphasis`).

## Fail-closed admin screens and visual editing

- Every admin endpoint enforces `Studeo\Cms\Contracts\CmsActorResolver` and `Studeo\Cms\Contracts\CmsAuthorizer` fail-closed via `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsAuthorized` and `Studeo\CmsInertiaVue\Support\CmsInertiaGuard`. Unauthenticated requests redirect to `login_route` when registered (unless expecting JSON) or abort with HTTP `401`; unauthorized actors receive HTTP `403`.
- **Pages (`/admin/cms/pages`)**: Renders `Cms/Pages` with hierarchical tree ordering, status filtering, striped `@studeo/vue-ui` tables, SEO preview via `Studeo\Cms\Services\CmsSeoService`, create/update/publish/unpublish/delete actions, sibling Up/Down reordering via `Studeo\Cms\Actions\ReorderPagesAction`, and visual-edit links (`/admin/cms/pages/{pageId}/edit`). When `cms.structure.frozen` is `true`, page creation and deletion are hidden and rejected, structural inputs (`slug`, `parent_id`, `template`, `blueprint_key`, `is_home`) are locked, while sibling reordering, copy updates, SEO metadata, publishing, and visual editing remain active.
- **Fragments (`/admin/cms/fragments`)**: Renders `Cms/Fragments` for CRUD, enable/disable toggles, structure-freeze enforcement on creation/deletion/`key`/`blueprint_key`, and visual-edit links.
- **Redirects (`/admin/cms/redirects`)**: Renders `Cms/Redirects` for CRUD, active toggles, hit counters, and clean error surfacing for self-redirects and unsafe URLs.
- **Menus & Menu Items (`/admin/cms/menus`, opt-out via `cms.menus.enabled`)**: When `Studeo\Cms\Cms::areMenusEnabled()` is `false`, `shell.menusEnabled` is `false`, the Menus navigation link is omitted, and every menu/item endpoint aborts HTTP `404` via `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsMenusEnabled`. When enabled, `Cms/Menus` and `CmsMenuItemsPanel` manage bounded menu containers (`max_root_items`, `max_depth`), enforce `cms.structure.frozen` on containers, and support nested item CRUD, page/URL destinations, sibling reordering, indent/outdent, and visibility toggles.
- **Visual editing bridge**: `Studeo\CmsInertiaVue\Http\Controllers\AdminPageVisualEditorController` and `Studeo\CmsInertiaVue\Http\Controllers\AdminFragmentVisualEditorController` attach and resolve draft editor payloads via `Studeo\Cms\Services\CmsContentBridge` and `Studeo\ContentInertiaVue\Support\ContentEditorProps`, rendering `cms-inertia-vue.page_editor_component` / `fragment_editor_component` (`Cms/PageEditor` / `Cms/FragmentEditor` by default) and failing closed when content access is denied.

## Installer and gallery

- `cms-inertia-vue:install` refuses `production` with a failing exit code, never modifies existing host files, optionally publishes `cms-inertia-vue-config`, inspects Vite/CSS/JS/package manifests via `Studeo\CmsInertiaVue\Install\HostAssets`, and reports Option `P1` and CSP guidance.
- `/cms-inertia-vue-gallery` (`cms-inertia-vue.gallery`) is registered strictly in `local` and `testing` environments, returns `X-Robots-Tag: noindex, nofollow` and `<meta name="robots" content="noindex, nofollow">`, and showcases `CmsTimelineBlock` and admin table contracts.

## Configuration

`Studeo\CmsInertiaVue\CmsInertiaVueServiceProvider` merges `config/cms-inertia-vue.php` and registers the `cms-inertia-vue-config` publish tag.

<!-- generated:config-keys -->
| Config Key | Type | Default |
| --- | --- | --- |
| `root_view` | `string` | `'cms-inertia-vue::app'` |
| `page_prefix` | `string` | `'Cms/'` |
| `page_editor_component` | `string` | `'Cms/PageEditor'` |
| `fragment_editor_component` | `string` | `'Cms/FragmentEditor'` |
| `login_route` | `string` | `'login'` |
| `routes.enabled` | `bool` | `true` |
| `routes.prefix` | `string` | `'admin/cms'` |
| `routes.middleware` | `array` | `['web']` |
| `routes.name_prefix` | `string` | `'cms-inertia-vue.'` |
| `widgets.timeline.enabled` | `bool` | `true` |
<!-- /generated:config-keys -->

# API

Public surface of `studeo/cms-inertia-vue` under namespace `Studeo\CmsInertiaVue\` and JavaScript package `@studeo/cms-inertia-vue`.

## Table of Contents

<!-- generated:contents -->
- [Public PHP classes](#public-php-classes)
- [Commands](#commands)
- [JavaScript exports and host hooks](#javascript-exports-and-host-hooks)
<!-- /generated:contents -->

## Public PHP classes

| Class | Purpose |
| --- | --- |
| `Studeo\CmsInertiaVue\CmsInertiaVueServiceProvider` | Merges config, loads Blade root view and translations, publishes `cms-inertia-vue-config`, registers `cms-inertia-vue:install`, and mounts admin and gallery routes. |
| `Studeo\CmsInertiaVue\Support\CmsInertiaGuard` | Fail-closed wrapper around `Studeo\Cms\Contracts\CmsActorResolver` and `Studeo\Cms\Contracts\CmsAuthorizer` plus freeze and menu capability helpers. |
| `Studeo\CmsInertiaVue\Support\CmsInertiaPage` | Resolves configurable page prefixes and host editor components and sets Inertia root view metadata. |
| `Studeo\CmsInertiaVue\Support\CmsAdminShellProps` | Builds shared navigation, capability, freeze, menu opt-out, and flash props for admin screens. |
| `Studeo\CmsInertiaVue\Support\TimelineViewHelper` | Normalizes `'timeline'` payloads and clamps `--start` / `--length` percentage strings. |
| `Studeo\CmsInertiaVue\Support\PageFormMapper` | Maps `Studeo\Cms\Data\CmsPageData` DTOs and status/visibility options to and from scalar Inertia payloads. |
| `Studeo\CmsInertiaVue\Support\PageTreeMapper` | Builds depth-annotated page tree rows with sibling move capabilities and non-circular parent options. |
| `Studeo\CmsInertiaVue\Support\MenuFormMapper` | Maps `Studeo\Cms\Data\CmsMenuData` and `Studeo\Cms\Data\CmsMenuItemData` DTOs to and from scalar form payloads. |
| `Studeo\CmsInertiaVue\Support\MenuTreeMapper` | Builds indented menu item rows with sibling move, indent, and outdent capabilities respecting `max_depth`. |
| `Studeo\CmsInertiaVue\Support\CmsAdminReader` | Read-only query, SEO preview (`Studeo\Cms\Services\CmsSeoService`), and visual-editor payload resolver (`Studeo\ContentInertiaVue\Support\ContentEditorProps`). |
| `Studeo\CmsInertiaVue\Support\CmsMenuReader` | Read-only menu query projection service returning menu summaries and workspace state. |
| `Studeo\CmsInertiaVue\Support\CmsPageMutationService` | Fail-closed coordinator invoking core page create, update, sibling reorder, publish, unpublish, and delete Actions. |
| `Studeo\CmsInertiaVue\Support\CmsFragmentMutationService` | Fail-closed coordinator invoking core fragment create, update, toggle, and delete Actions. |
| `Studeo\CmsInertiaVue\Support\CmsRedirectMutationService` | Fail-closed coordinator invoking core redirect create, update, toggle, and delete Actions. |
| `Studeo\CmsInertiaVue\Support\CmsMenuMutationService` | Fail-closed coordinator invoking core menu create, update, toggle, and delete Actions. |
| `Studeo\CmsInertiaVue\Support\CmsMenuItemMutationService` | Fail-closed coordinator invoking core menu item create, update, reorder, indent, outdent, toggle, and delete Actions. |
| `Studeo\CmsInertiaVue\Support\CmsMutationResponder` | Translates CMS domain, authorization, and not-found exceptions into Inertia redirects or HTTP status responses. |
| `Studeo\CmsInertiaVue\Http\Middleware\UseCmsRootView` | Sets Inertia's root Blade view for CMS admin and gallery routes. |
| `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsMenusEnabled` | Aborts with HTTP `404` on menu routes when `cms.menus.enabled` is disabled. |
| `Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsAuthorized` | Enforces scalar actor presence and `Studeo\Cms\Enums\CmsAbility` permissions fail-closed. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminPagesController` | Controller serving Pages Inertia views and fail-closed page/SEO/reorder actions. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminPageVisualEditorController` | Invokable controller rendering the configured `page_editor_component` with `ContentEditorProps`. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminFragmentsController` | Controller serving Fragments Inertia views and fail-closed fragment mutations. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminFragmentVisualEditorController` | Invokable controller rendering the configured `fragment_editor_component` with `ContentEditorProps`. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminRedirectsController` | Controller serving Redirects Inertia views and fail-closed redirect mutations. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminMenusController` | Controller serving Menus Inertia views and fail-closed container mutations when `cms.menus.enabled` is enabled. |
| `Studeo\CmsInertiaVue\Http\Controllers\AdminMenuItemsController` | Controller handling menu item mutations, reordering, indent/outdent, and visibility toggles. |
| `Studeo\CmsInertiaVue\Console\InstallCommand` | Non-destructive `cms-inertia-vue:install` Artisan setup guide. |
| `Studeo\CmsInertiaVue\Install\HostAssets` | Read-only host asset inspector checking Vite aliases, Tailwind CSS 4, CSS/JS entries, and Option `P1` peers. |
| `Studeo\CmsInertiaVue\Install\HostFile` | Read-only descriptor checking required import/source directives in a host asset file. |
| `Studeo\CmsInertiaVue\Gallery\GalleryFixtures` | Deterministic showcase payloads for the local/testing gallery. |
| `Studeo\CmsInertiaVue\Gallery\GalleryController` | Invokable controller serving `/cms-inertia-vue-gallery` with `noindex, nofollow` headers. |

## Commands

<!-- generated:commands -->
| Command | Description |
| --- | --- |
| `cms-inertia-vue:install` | Guide host application setup for the Inertia + Vue 3 frontend of studeo/cms. |
<!-- /generated:commands -->

## JavaScript exports and host hooks

- **Pages & resolver**: `cmsPages` (`Pages`, `PageEditor`, `Fragments`, `FragmentEditor`, `Redirects`, `Menus`, `Gallery`) and `resolveCmsPage(name, prefix)`.
- **Components & renderers**: `CmsAdminLayout`, `CmsMenuItemsPanel`, `CmsTimelineBlock`, `CmsTimelineEditor`, and `cmsContentRenderers` (for `provide(CONTENT_RENDERERS_KEY, ...)`).
- **Visual editor hooks**: Configure `cms-inertia-vue.page_editor_component` or `cms-inertia-vue.fragment_editor_component` to substitute host Inertia page components.
- **CSS tokens**: Override `--cms-surface`, `--cms-surface-subtle`, `--cms-border`, `--cms-text`, `--cms-muted`, `--cms-accent`, `--cms-accent-foreground`, `--cms-critical`, `--cms-bar`, `--cms-radius-control`, and `--cms-radius-container` in host stylesheets.

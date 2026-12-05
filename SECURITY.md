# Security

Please report suspected security vulnerabilities privately to the package maintainer before public disclosure.

## Security boundaries

- **Host-owned Vue (Option `P1`)**: `studeo/cms-inertia-vue` never ships or bundles `vue`, `@inertiajs/vue3`, `@studeo/vue-ui`, or `@studeo/content-inertia-vue` inside `dist/`.
- **Fail-closed authorization**: Every admin route, mutation, and visual-editor controller enforces `Studeo\Cms\Contracts\CmsActorResolver` and `Studeo\Cms\Contracts\CmsAuthorizer` via `EnsureCmsAuthorized` and `CmsInertiaGuard`.
- **Disabled menus fail-closed**: When `cms.menus.enabled` is `false`, `EnsureCmsMenusEnabled` runs before authorization on menu routes and aborts with HTTP `404`.
- **Structure freeze enforcement**: When `cms.structure.frozen` is `true`, container and structural creation, deletion, and structural input mutations remain blocked while sibling page reordering stays enabled.
- **CSP compatibility**: The Inertia root Blade view attaches `Vite::cspNonce()` to inline `<style>` tags without unsafe-inline script expressions.
- **Non-destructive installer & environment gating**: `cms-inertia-vue:install` refuses `production` and never overwrites host files; `/cms-inertia-vue-gallery` is registered strictly in `local` and `testing` environments and emits `noindex, nofollow`.

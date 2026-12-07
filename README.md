# Studeo CMS Inertia Vue

Inertia.js + Vue 3 administration workspace and `'timeline'` widget frontend for `studeo/cms`, built on `studeo/content-inertia-vue`, `studeo/vue-ui`, and Tailwind CSS 4.

## Table of Contents

<!-- generated:contents -->
- [Status](#status)
- [Overview](#overview)
- [Installation](#installation)
- [Documentation](#documentation)
- [License](#license)
<!-- /generated:contents -->

## Status

Published for the maintainer's own use and offered as-is under the MIT license. The version line is `0.x`: a minor release may break, so pin `^0.2`. Issues and pull requests may go unanswered; forks are welcome. Security reports go through the private reporting route in [SECURITY.md](SECURITY.md).

## Overview

`studeo/cms-inertia-vue` provides thin Inertia.js + Vue 3 presentation adapters around `studeo/cms` queries, actions, SEO previews, bounded navigation menus, and `studeo/content-inertia-vue` visual editing.

- **Host-owned Vue (Option `P1`)**: `dist/` keeps `vue`, `@inertiajs/vue3`, `@studeo/vue-ui`, and `@studeo/content-inertia-vue` external so host applications bundle one shared runtime.
- **Fail-closed authorization**: Every admin controller and mutation service enforces `Studeo\Cms\Contracts\CmsActorResolver` and `Studeo\Cms\Contracts\CmsAuthorizer`.
- **Opt-out bounded menus**: `/admin/cms/menus` integrates `CmsMenu` and `CmsMenuItem` management when `cms.menus.enabled` is `true`, and hides navigation + aborts `404` when disabled.
- **Structure freeze parity**: When `cms.structure.frozen` is `true`, creation, deletion, and structural metadata edits are locked while copy updates, publishing, SEO metadata, menu items, and sibling page reordering remain enabled.

## Installation

1. Require `studeo/cms` and `studeo/cms-inertia-vue` via Composer (mutually exclusive with `studeo/cms-livewire`):

```bash
composer require studeo/cms-inertia-vue:^0.2
```

2. Publish configuration if needed:

```bash
php artisan vendor:publish --tag=cms-inertia-vue-config
```

3. Run the non-destructive setup guides:

```bash
php artisan cms:install --frontend=inertia
php artisan content-inertia-vue:install
php artisan cms-inertia-vue:install
```

4. Alias `@studeo/vue-ui`, `@studeo/content-inertia-vue`, and `@studeo/cms-inertia-vue` in your host Vite configuration, import their stylesheets and `@source` globs, and compose `resolveCmsPage` + `cmsContentRenderers` in your Inertia application entrypoint.

## Documentation

- Principles & boundaries: [DESIGN.md](DESIGN.md)
- Observable behavior & configuration: [SPEC.md](SPEC.md)
- Public API & Artisan commands: [API.md](API.md)
- Release notes: [CHANGELOG.md](CHANGELOG.md)

## License

MIT. See [LICENSE](LICENSE).

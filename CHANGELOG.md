# Changelog

Breaking and notable changes per release, following [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). While the version is `0.x`, a minor release may break.

## [Unreleased]

## [0.2.0]

### Changed
- Raised minimum dependencies to `studeo/cms` `^0.2` and `studeo/content-inertia-vue` `^0.2` (bringing `studeo/content` `^0.2` preset-driven media upload requirements and improved image upload error/staging feedback).

## [0.1.0]

First release: Inertia.js + Vue 3 admin screens and `'timeline'` widget frontend for `studeo/cms` built with `studeo/vue-ui` and `studeo/content-inertia-vue` under host-owned Vue (Option `P1`). Provides fail-closed Inertia admin screens for pages (tree view, SEO preview, publish/unpublish, and sibling reordering), fragments, redirects, and opt-out bounded menus and menu items; `cms.structure.frozen` UI and controller enforcement; `'timeline'` public Vue renderer (`CmsTimelineBlock`) and interactive `ContentInspectorDrawer` editor (`CmsTimelineEditor`) plus `cmsContentRenderers`; configurable `page_editor_component` and `fragment_editor_component` visual-editor delegation hooks; non-destructive `php artisan cms-inertia-vue:install`; `/cms-inertia-vue-gallery`; and PostgreSQL, MySQL, and Vitest test support.

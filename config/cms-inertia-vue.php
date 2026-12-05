<?php

declare(strict_types=1);

return [
    /*
    | Root Blade view rendered by Inertia responses for CMS admin and gallery routes.
    */
    'root_view' => 'cms-inertia-vue::app',

    /*
    | Prefix prepended to built-in Inertia page component names resolved by resolveCmsPage().
    */
    'page_prefix' => 'Cms/',

    /*
    | Full Inertia component name rendered by AdminPageVisualEditorController.
    */
    'page_editor_component' => 'Cms/PageEditor',

    /*
    | Full Inertia component name rendered by AdminFragmentVisualEditorController.
    */
    'fragment_editor_component' => 'Cms/FragmentEditor',

    /*
    | Named route used to redirect unauthenticated visitors on gated screens.
    | When absent or empty, gated screens return HTTP 401 instead.
    */
    'login_route' => 'login',

    /*
    | Admin route configuration for Pages, Fragments, Redirects, Menus, and visual editing.
    */
    'routes' => [
        'enabled' => true,
        'prefix' => 'admin/cms',
        'middleware' => ['web'],
        'name_prefix' => 'cms-inertia-vue.',
    ],

    /*
    | Opt-in toggle indicating whether the 'timeline' BlockTypeDefinition widget UI is enabled.
    */
    'widgets' => [
        'timeline' => [
            'enabled' => true,
        ],
    ],
];

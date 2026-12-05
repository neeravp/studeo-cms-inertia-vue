<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response;
use Studeo\Cms\Data\CmsFragmentData;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Models\CmsFragment;
use Studeo\CmsInertiaVue\Support\CmsAdminReader;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsInertiaGuard;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;

/**
 * Mounts ContentInertiaVue's dual-mode visual editor for a CmsFragment using the configured host Inertia component hook.
 */
final class AdminFragmentVisualEditorController
{
    public function __invoke(
        Request $request,
        int $fragmentId,
        CmsInertiaGuard $guard,
        CmsAdminReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): Response {
        $actorId = $guard->authorize(CmsAbility::FragmentUpdate, 'fragment', $fragmentId);
        $fragment = CmsFragment::query()->find($fragmentId);

        if ($fragment === null) {
            abort(404);
        }

        $resolved = $reader->resolveFragmentEditorProps($fragment, $actorId);
        $component = CmsInertiaPage::resolveConfiguredComponent('cms-inertia-vue.fragment_editor_component', 'FragmentEditor');
        $prefix = $this->routeNamePrefix();

        return $pages->renderComponent($component, [
            'fragment' => CmsFragmentData::fromModel($fragment)->toArray(),
            'fragmentName' => $fragment->name,
            'fragmentKey' => $fragment->key,
            'fragmentEnabled' => $fragment->is_enabled,
            'contentAuthorized' => $resolved['contentAuthorized'],
            'editor' => $resolved['editor'],
            'backUrl' => route($prefix.'fragments.index'),
            'shell' => $shell->forSection($request, 'fragments'),
        ], "Edit {$fragment->name} — CMS");
    }

    private function routeNamePrefix(): string
    {
        $configured = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');

        return is_string($configured) && $configured !== '' ? $configured : 'cms-inertia-vue.';
    }
}

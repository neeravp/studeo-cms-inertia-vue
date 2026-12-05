<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets Inertia's root Blade view from configuration for CMS admin and gallery routes.
 */
final class UseCmsRootView
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configured = config('cms-inertia-vue.root_view', 'cms-inertia-vue::app');
        $rootView = is_string($configured) && $configured !== '' ? $configured : 'cms-inertia-vue::app';

        Inertia::setRootView($rootView);

        return $next($request);
    }
}

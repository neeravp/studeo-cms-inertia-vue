<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Studeo\Cms\Cms;
use Symfony\Component\HttpFoundation\Response;

/**
 * Returns HTTP 404 for menu administration endpoints when opt-out menus are disabled.
 */
final class EnsureCmsMenusEnabled
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Cms::areMenusEnabled()) {
            abort(404);
        }

        return $next($request);
    }
}

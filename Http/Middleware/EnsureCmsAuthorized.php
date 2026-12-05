<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\CmsInertiaVue\Support\CmsInertiaGuard;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fails closed on admin routes when no CMS actor is resolved or the required ability is denied.
 */
final class EnsureCmsAuthorized
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $ability): Response
    {
        if ($this->guard->resolveActorId() === null) {
            return $this->unauthenticatedResponse($request);
        }

        $parsed = CmsAbility::tryFrom($ability);

        if ($parsed === null || ! $this->guard->can($parsed)) {
            abort(403);
        }

        return $next($request);
    }

    private function unauthenticatedResponse(Request $request): Response
    {
        $loginRoute = config('cms-inertia-vue.login_route');

        if ($this->shouldRedirectToLogin($request, $loginRoute)) {
            return redirect()->guest(route((string) $loginRoute));
        }

        abort(401);
    }

    private function shouldRedirectToLogin(Request $request, mixed $loginRoute): bool
    {
        return ! $request->expectsJson()
            && is_string($loginRoute)
            && $loginRoute !== ''
            && Route::has($loginRoute);
    }
}

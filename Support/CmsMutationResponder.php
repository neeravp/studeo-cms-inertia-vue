<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Studeo\Cms\Exceptions\CmsAuthorizationException;
use Studeo\Cms\Exceptions\CmsException;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Translates CMS domain, authorization, and not-found exceptions into Inertia redirects or HTTP status responses.
 */
final class CmsMutationResponder
{
    /**
     * @param  Closure(): (string|null)  $operation
     */
    public function run(Request $request, Closure $operation, string $redirectUrl): Response
    {
        return $this->runReturningRedirect(
            $request,
            static fn (): array => ['status' => $operation(), 'redirect' => $redirectUrl],
            $redirectUrl,
        );
    }

    /**
     * @param  Closure(): array{status: ?string, redirect: string}  $operation
     */
    public function runReturningRedirect(Request $request, Closure $operation, string $fallbackUrl): Response
    {
        try {
            $result = $operation();

            return $this->successRedirect($result['redirect'], $result['status']);
        } catch (CmsAuthorizationException $exception) {
            abort(403, $exception->getMessage());
        } catch (CmsNotFoundException $exception) {
            abort(404, $exception->getMessage());
        } catch (CmsException $exception) {
            return $this->errorResponse($request, $fallbackUrl, $exception->getMessage());
        }
    }

    private function successRedirect(string $redirectUrl, ?string $status): RedirectResponse
    {
        $response = redirect()->to($redirectUrl, 303);

        if (is_string($status) && $status !== '') {
            $response->with('cms_status', $status);
        }

        return $response;
    }

    private function errorResponse(Request $request, string $redirectUrl, string $message): Response
    {
        if ($this->wantsPureJson($request)) {
            return response()->json(['message' => $message], 422);
        }

        return redirect()
            ->to($redirectUrl, 303)
            ->with('cms_error', $message)
            ->withErrors(['cms' => $message]);
    }

    private function wantsPureJson(Request $request): bool
    {
        return $request->wantsJson() && ! $request->header('X-Inertia');
    }
}

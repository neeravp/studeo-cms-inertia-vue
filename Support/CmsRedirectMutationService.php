<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Actions\CreateRedirectAction;
use Studeo\Cms\Actions\DeleteRedirectAction;
use Studeo\Cms\Actions\UpdateRedirectAction;
use Studeo\Cms\Data\CreateRedirectInput;
use Studeo\Cms\Data\UpdateRedirectInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Studeo\Cms\Models\CmsRedirect;

/**
 * Coordinates fail-closed CmsRedirect mutations from Inertia controllers.
 */
final class CmsRedirectMutationService
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly CreateRedirectAction $createRedirect,
        private readonly UpdateRedirectAction $updateRedirect,
        private readonly DeleteRedirectAction $deleteRedirect,
    ) {}

    /**
     * @param  array<string, mixed>  $form
     */
    public function createRedirect(array $form): int
    {
        $actorId = $this->guard->authorize(CmsAbility::RedirectManage, 'redirect');
        $input = CreateRedirectInput::fromValidated($this->mapPayload($form));
        $redirect = ($this->createRedirect)($input, $actorId);

        return $redirect->id;
    }

    /**
     * @param  array<string, mixed>  $form
     */
    public function updateRedirect(int $redirectId, array $form): void
    {
        $actorId = $this->guard->authorize(CmsAbility::RedirectManage, 'redirect', $redirectId);
        $redirect = $this->requireRedirect($redirectId);
        $input = UpdateRedirectInput::fromValidated(array_intersect_key($this->mapPayload($form), $form));
        ($this->updateRedirect)($redirect, $input, $actorId);
    }

    public function toggleActive(int $redirectId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::RedirectManage, 'redirect', $redirectId);
        $redirect = $this->requireRedirect($redirectId);
        $nextState = ! $redirect->is_active;
        $input = UpdateRedirectInput::fromValidated(['is_active' => $nextState]);
        ($this->updateRedirect)($redirect, $input, $actorId);

        return $nextState;
    }

    public function deleteRedirect(int $redirectId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::RedirectManage, 'redirect', $redirectId);
        $redirect = $this->requireRedirect($redirectId);
        ($this->deleteRedirect)($redirect, $actorId);
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    private function mapPayload(array $form): array
    {
        return [
            'source_path' => trim((string) ($form['source_path'] ?? '')),
            'target_url' => trim((string) ($form['target_url'] ?? '')),
            'status_code' => is_numeric($form['status_code'] ?? null) ? (int) $form['status_code'] : 301,
            'is_active' => (bool) ($form['is_active'] ?? true),
        ];
    }

    private function requireRedirect(int $redirectId): CmsRedirect
    {
        $redirect = CmsRedirect::query()->find($redirectId);

        if ($redirect === null) {
            throw CmsNotFoundException::redirect($redirectId);
        }

        return $redirect;
    }
}

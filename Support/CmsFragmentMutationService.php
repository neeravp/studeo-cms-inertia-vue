<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Actions\CreateFragmentAction;
use Studeo\Cms\Actions\DeleteFragmentAction;
use Studeo\Cms\Actions\UpdateFragmentAction;
use Studeo\Cms\Data\CreateFragmentInput;
use Studeo\Cms\Data\UpdateFragmentInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Studeo\Cms\Models\CmsFragment;

/**
 * Coordinates fail-closed CmsFragment mutations from Inertia controllers.
 */
final class CmsFragmentMutationService
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly CreateFragmentAction $createFragment,
        private readonly UpdateFragmentAction $updateFragment,
        private readonly DeleteFragmentAction $deleteFragment,
    ) {}

    /**
     * @param  array<string, mixed>  $form
     */
    public function createFragment(array $form): int
    {
        $actorId = $this->guard->authorize(CmsAbility::FragmentCreate, 'fragment');
        $input = CreateFragmentInput::fromValidated($this->mapPayload($form));
        $fragment = ($this->createFragment)($input, $actorId);

        return $fragment->id;
    }

    /**
     * @param  array<string, mixed>  $form
     */
    public function updateFragment(int $fragmentId, array $form): void
    {
        $actorId = $this->guard->authorize(CmsAbility::FragmentUpdate, 'fragment', $fragmentId);
        $fragment = $this->requireFragment($fragmentId);
        $input = UpdateFragmentInput::fromValidated(array_intersect_key($this->mapPayload($form), $form));
        ($this->updateFragment)($fragment, $input, $actorId);
    }

    public function toggleEnabled(int $fragmentId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::FragmentUpdate, 'fragment', $fragmentId);
        $fragment = $this->requireFragment($fragmentId);
        $nextState = ! $fragment->is_enabled;
        $input = UpdateFragmentInput::fromValidated(['is_enabled' => $nextState]);
        ($this->updateFragment)($fragment, $input, $actorId);

        return $nextState;
    }

    public function deleteFragment(int $fragmentId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::FragmentDelete, 'fragment', $fragmentId);
        $fragment = $this->requireFragment($fragmentId);
        ($this->deleteFragment)($fragment, $actorId);
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    private function mapPayload(array $form): array
    {
        return [
            'key' => strtolower(trim((string) ($form['key'] ?? ''))),
            'name' => trim((string) ($form['name'] ?? '')),
            'description' => $this->nullableTrimmed($form['description'] ?? null),
            'blueprint_key' => $this->nullableTrimmed($form['blueprint_key'] ?? null),
            'is_enabled' => (bool) ($form['is_enabled'] ?? true),
        ];
    }

    private function requireFragment(int $fragmentId): CmsFragment
    {
        $fragment = CmsFragment::query()->find($fragmentId);

        if ($fragment === null) {
            throw CmsNotFoundException::fragment($fragmentId);
        }

        return $fragment;
    }

    private function nullableTrimmed(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}

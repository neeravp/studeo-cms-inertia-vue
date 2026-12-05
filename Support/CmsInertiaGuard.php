<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Cms;
use Studeo\Cms\Contracts\CmsActorResolver;
use Studeo\Cms\Contracts\CmsAuthorizationContext;
use Studeo\Cms\Contracts\CmsAuthorizer;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsAuthorizationException;

/**
 * Enforces fail-closed actor resolution and CmsAuthorizer checks for Inertia CMS controllers.
 */
final class CmsInertiaGuard
{
    public function __construct(
        private readonly CmsActorResolver $actors,
        private readonly CmsAuthorizer $authorizer,
    ) {}

    public function resolveActorId(): ?string
    {
        $actorId = $this->actors->resolveActorId();

        if (! is_string($actorId)) {
            return null;
        }

        $trimmed = trim($actorId);

        return $trimmed === '' ? null : $trimmed;
    }

    public function requireActorId(): string
    {
        $actorId = $this->resolveActorId();

        if ($actorId === null) {
            throw CmsAuthorizationException::denied('An authenticated actor is required for CMS administration.');
        }

        return $actorId;
    }

    public function can(
        CmsAbility $ability,
        ?string $resourceType = null,
        int|string|null $resourceId = null,
    ): bool {
        $actorId = $this->resolveActorId();

        if ($actorId === null) {
            return false;
        }

        $context = new CmsAuthorizationContext($actorId, $ability, $resourceType, $resourceId);

        return $this->authorizer->allows($context);
    }

    public function isStructureFrozen(): bool
    {
        return Cms::isStructureFrozen();
    }

    public function areMenusEnabled(): bool
    {
        return Cms::areMenusEnabled();
    }

    public function canCreatePage(): bool
    {
        return ! $this->isStructureFrozen() && $this->can(CmsAbility::PageCreate, 'page');
    }

    public function canDeletePage(): bool
    {
        return ! $this->isStructureFrozen() && $this->can(CmsAbility::PageDelete, 'page');
    }

    public function canCreateFragment(): bool
    {
        return ! $this->isStructureFrozen() && $this->can(CmsAbility::FragmentCreate, 'fragment');
    }

    public function canDeleteFragment(): bool
    {
        return ! $this->isStructureFrozen() && $this->can(CmsAbility::FragmentDelete, 'fragment');
    }

    public function canCreateMenu(): bool
    {
        return $this->areMenusEnabled() && ! $this->isStructureFrozen() && $this->can(CmsAbility::MenuCreate, 'menu');
    }

    public function canUpdateMenu(): bool
    {
        return $this->areMenusEnabled() && $this->can(CmsAbility::MenuUpdate, 'menu');
    }

    public function canDeleteMenu(): bool
    {
        return $this->areMenusEnabled() && ! $this->isStructureFrozen() && $this->can(CmsAbility::MenuDelete, 'menu');
    }

    public function authorize(
        CmsAbility $ability,
        ?string $resourceType = null,
        int|string|null $resourceId = null,
    ): string {
        $actorId = $this->requireActorId();
        $context = new CmsAuthorizationContext($actorId, $ability, $resourceType, $resourceId);

        if (! $this->authorizer->allows($context)) {
            throw CmsAuthorizationException::denied("You are not authorized for [{$ability->value}].");
        }

        return $actorId;
    }
}

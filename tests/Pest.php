<?php

declare(strict_types=1);

use Studeo\Cms\Contracts\CmsActorResolver;
use Studeo\Cms\Contracts\CmsAuthorizationContext;
use Studeo\Cms\Contracts\CmsAuthorizer;
use Studeo\CmsInertiaVue\Tests\TestCase;
use Studeo\Content\Contracts\ContentActorResolver;
use Studeo\Content\Contracts\ContentAuthorizationContext;
use Studeo\Content\Contracts\ContentAuthorizer;

uses(TestCase::class)->in('Architecture', 'Feature', 'Unit');

/**
 * @param  list<string>|bool  $cmsAbilities
 * @param  list<string>|bool  $contentAbilities
 */
function actingAsCmsActor(
    ?string $actorId = 'editor-1',
    array|bool $cmsAbilities = true,
    array|bool $contentAbilities = true,
): void {
    app()->bind(CmsActorResolver::class, static fn (): CmsActorResolver => new class($actorId) implements CmsActorResolver
    {
        public function __construct(private readonly ?string $actorId) {}

        public function resolveActorId(): ?string
        {
            return $this->actorId;
        }
    });

    app()->bind(CmsAuthorizer::class, static fn (): CmsAuthorizer => new class($cmsAbilities) implements CmsAuthorizer
    {
        /**
         * @param  list<string>|bool  $allowed
         */
        public function __construct(private readonly array|bool $allowed) {}

        public function allows(CmsAuthorizationContext $context): bool
        {
            if (is_bool($this->allowed)) {
                return $this->allowed;
            }

            return in_array($context->ability->value, $this->allowed, true);
        }
    });

    app()->bind(ContentActorResolver::class, static fn (): ContentActorResolver => new class($actorId) implements ContentActorResolver
    {
        public function __construct(private readonly ?string $actorId) {}

        public function resolveActorId(): ?string
        {
            return $this->actorId;
        }
    });

    app()->bind(ContentAuthorizer::class, static fn (): ContentAuthorizer => new class($contentAbilities) implements ContentAuthorizer
    {
        /**
         * @param  list<string>|bool  $allowed
         */
        public function __construct(private readonly array|bool $allowed) {}

        public function allows(ContentAuthorizationContext $context): bool
        {
            if (is_bool($this->allowed)) {
                return $this->allowed;
            }

            return in_array($context->ability->value, $this->allowed, true);
        }
    });
}

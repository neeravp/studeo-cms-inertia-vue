<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Illuminate\Auth\Access\AuthorizationException;
use Studeo\Cms\Cms;
use Studeo\Cms\Data\CmsFragmentData;
use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Data\CmsRedirectData;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Enums\CmsPageStatus;
use Studeo\Cms\Models\CmsFragment;
use Studeo\Cms\Models\CmsPage;
use Studeo\Cms\Queries\ListFragmentsQuery;
use Studeo\Cms\Queries\ListPagesQuery;
use Studeo\Cms\Queries\ListRedirectsQuery;
use Studeo\Cms\Services\CmsContentBridge;
use Studeo\Cms\Services\CmsSeoService;
use Studeo\Content\Enums\DocumentState;
use Studeo\Content\Exceptions\CapabilityViolationException;
use Studeo\Content\Services\BlueprintRegistry;
use Studeo\ContentInertiaVue\Support\ContentEditorProps;

/**
 * Read-only query and SEO/Content projection service returning scalar arrays for Inertia CMS screens.
 */
final class CmsAdminReader
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly ListPagesQuery $listPages,
        private readonly ListFragmentsQuery $listFragments,
        private readonly ListRedirectsQuery $listRedirects,
        private readonly CmsSeoService $seo,
        private readonly CmsContentBridge $contentBridge,
        private readonly BlueprintRegistry $blueprints,
    ) {}

    /**
     * @return array{
     *     rows: list<array<string, mixed>>,
     *     parentOptions: list<array{value: string, label: string}>
     * }
     */
    public function listPageTree(?string $statusFilter = null): array
    {
        $actorId = $this->guard->authorize(CmsAbility::PageView, 'page');
        $allPages = ($this->listPages)($actorId);
        $filtered = $this->filterPagesByStatus($allPages, $statusFilter);

        return [
            'rows' => PageTreeMapper::buildTreeRows($filtered),
            'parentOptions' => PageTreeMapper::parentOptions($allPages),
        ];
    }

    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical_url: string,
     *     robots: string,
     *     is_public: bool,
     *     has_json_ld: bool
     * }|null
     */
    public function seoPreviewForPage(int $pageId): ?array
    {
        $this->guard->authorize(CmsAbility::PageView, 'page', $pageId);
        $page = CmsPage::query()->find($pageId);

        if ($page === null) {
            return null;
        }

        $meta = $this->seo->forPage($page);
        $jsonLd = $this->seo->serializeJsonLd($meta);

        return [
            'title' => (string) ($meta->title ?? ''),
            'description' => (string) ($meta->description ?? ''),
            'canonical_url' => (string) ($meta->canonicalUrl ?? ''),
            'robots' => $meta->robots->value,
            'is_public' => $meta->isPublic,
            'has_json_ld' => $this->hasNonEmptyJsonLd($jsonLd),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listFragments(): array
    {
        $actorId = $this->guard->authorize(CmsAbility::FragmentView, 'fragment');

        return array_map(
            static fn (CmsFragmentData $fragment): array => [
                'id' => $fragment->id,
                'key' => $fragment->key,
                'name' => $fragment->name,
                'description' => (string) ($fragment->description ?? ''),
                'blueprint_key' => (string) ($fragment->blueprintKey ?? ''),
                'is_enabled' => $fragment->isEnabled,
            ],
            ($this->listFragments)($actorId),
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listRedirects(): array
    {
        $actorId = $this->guard->authorize(CmsAbility::RedirectView, 'redirect');

        return array_map(
            static fn (CmsRedirectData $redirect): array => [
                'id' => $redirect->id,
                'source_path' => $redirect->sourcePath,
                'target_url' => $redirect->targetUrl,
                'status_code' => $redirect->statusCode,
                'is_active' => $redirect->isActive,
                'hits' => $redirect->hits,
            ],
            ($this->listRedirects)($actorId),
        );
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function blueprintOptions(): array
    {
        return array_map(
            static fn (string $key): array => ['value' => $key, 'label' => $key],
            $this->blueprints->keys(),
        );
    }

    /**
     * @return array{editor: array<string, mixed>|null, contentAuthorized: bool}
     */
    public function resolvePageEditorProps(CmsPage $page, string $actorId): array
    {
        try {
            $this->contentBridge->ensurePageDocument($page, $actorId, DocumentState::Draft);
            $props = ContentEditorProps::editable(Cms::pageMorphAlias(), (string) $page->id, $actorId, $page->blueprint_key);

            return $this->editorResult($props);
        } catch (AuthorizationException|CapabilityViolationException) {
            return ['editor' => null, 'contentAuthorized' => false];
        }
    }

    /**
     * @return array{editor: array<string, mixed>|null, contentAuthorized: bool}
     */
    public function resolveFragmentEditorProps(CmsFragment $fragment, string $actorId): array
    {
        try {
            $this->contentBridge->ensureFragmentDocument($fragment, $actorId, DocumentState::Draft);
            $props = ContentEditorProps::editable(Cms::fragmentMorphAlias(), (string) $fragment->id, $actorId, $fragment->blueprint_key);

            return $this->editorResult($props);
        } catch (AuthorizationException|CapabilityViolationException) {
            return ['editor' => null, 'contentAuthorized' => false];
        }
    }

    /**
     * @param  array<string, mixed>  $props
     * @return array{editor: array<string, mixed>|null, contentAuthorized: bool}
     */
    private function editorResult(array $props): array
    {
        if (($props['editable'] ?? false) !== true) {
            return ['editor' => null, 'contentAuthorized' => false];
        }

        return ['editor' => $props, 'contentAuthorized' => true];
    }

    /**
     * @param  list<CmsPageData>  $pages
     * @return list<CmsPageData>
     */
    private function filterPagesByStatus(array $pages, ?string $statusFilter): array
    {
        if ($this->isEmptyFilter($statusFilter)) {
            return $pages;
        }

        $status = CmsPageStatus::tryFrom((string) $statusFilter);

        if ($status === null) {
            return $pages;
        }

        return array_values(array_filter(
            $pages,
            static fn (CmsPageData $page): bool => $page->status === $status,
        ));
    }

    private function isEmptyFilter(?string $statusFilter): bool
    {
        return $statusFilter === null || $statusFilter === '';
    }

    private function hasNonEmptyJsonLd(?string $jsonLd): bool
    {
        return $jsonLd !== null && $jsonLd !== '';
    }
}

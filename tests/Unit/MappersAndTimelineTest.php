<?php

declare(strict_types=1);

use Studeo\Cms\Data\CmsMenuItemData;
use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Enums\CmsPageStatus;
use Studeo\Cms\Enums\CmsVisibility;
use Studeo\Cms\Enums\MenuTarget;
use Studeo\CmsInertiaVue\Support\MenuFormMapper;
use Studeo\CmsInertiaVue\Support\MenuTreeMapper;
use Studeo\CmsInertiaVue\Support\PageFormMapper;
use Studeo\CmsInertiaVue\Support\PageTreeMapper;
use Studeo\CmsInertiaVue\Support\TimelineViewHelper;

it('normalizes and clamps timeline payloads without bar overflow', function (): void {
    $normalized = TimelineViewHelper::normalizePayload([
        'title' => '  Delivery Plan  ',
        'columns' => [' Q1 ', '', 'Q2'],
        'rows' => [
            ['label' => ' Phase A ', 'start_pct' => 70, 'length_pct' => 60, 'emphasis' => 'critical'],
            ['label' => ' Phase B ', 'start_pct' => -10, 'length_pct' => 25, 'emphasis' => 'other'],
        ],
    ]);

    expect($normalized['title'])->toBe('Delivery Plan')
        ->and($normalized['first_column_label'])->toBe('Workstream')
        ->and($normalized['columns'])->toBe(['Q1', 'Q2'])
        ->and($normalized['rows'][0]['length_pct'])->toBe(30.0)
        ->and($normalized['rows'][0]['emphasis'])->toBe('critical')
        ->and($normalized['rows'][1]['start_pct'])->toBe(0.0)
        ->and($normalized['rows'][1]['emphasis'])->toBe('normal')
        ->and(TimelineViewHelper::clampLength(80, 50))->toBe('20%')
        ->and(TimelineViewHelper::formatPercent(45.5))->toBe('45.5%');
});

it('builds page tree rows with sibling move capabilities and excludes descendants from parent options', function (): void {
    $root = new CmsPageData(
        id: 1, parentId: null, slug: 'home', path: '', isHome: true, title: 'Home', subtitle: null,
        template: null, blueprintKey: null, status: CmsPageStatus::Published, visibility: CmsVisibility::Public,
        accessPolicyKey: null, unauthorizedRedirect: null, position: 0, isInSitemap: true,
        publishedAt: null, unpublishedAt: null, seoTitle: null, seoDescription: null,
        seoRobots: null, ogImageUrl: null, ogImageAlt: null, updatedAt: null,
    );
    $second = new CmsPageData(
        id: 2, parentId: null, slug: 'about', path: 'about', isHome: false, title: 'About', subtitle: null,
        template: null, blueprintKey: null, status: CmsPageStatus::Draft, visibility: CmsVisibility::Public,
        accessPolicyKey: null, unauthorizedRedirect: null, position: 1, isInSitemap: true,
        publishedAt: null, unpublishedAt: null, seoTitle: null, seoDescription: null,
        seoRobots: null, ogImageUrl: null, ogImageAlt: null, updatedAt: null,
    );
    $child = new CmsPageData(
        id: 3, parentId: 2, slug: 'team', path: 'about/team', isHome: false, title: 'Team', subtitle: null,
        template: null, blueprintKey: null, status: CmsPageStatus::Draft, visibility: CmsVisibility::Public,
        accessPolicyKey: null, unauthorizedRedirect: null, position: 0, isInSitemap: true,
        publishedAt: null, unpublishedAt: null, seoTitle: null, seoDescription: null,
        seoRobots: null, ogImageUrl: null, ogImageAlt: null, updatedAt: null,
    );

    $rows = PageTreeMapper::buildTreeRows([$root, $second, $child]);
    $options = PageTreeMapper::parentOptions([$root, $second, $child], 2);
    $partialUpdate = PageFormMapper::toUpdatePayload(['title' => 'Updated Home']);

    expect($rows[0]['can_move_up'])->toBeFalse()
        ->and($rows[0]['can_move_down'])->toBeTrue()
        ->and($rows[1]['can_move_up'])->toBeTrue()
        ->and($rows[1]['can_move_down'])->toBeFalse()
        ->and($rows[2]['depth'])->toBe(1)
        ->and(array_column($options, 'value'))->toBe(['1'])
        ->and($partialUpdate)->toBe(['title' => 'Updated Home']);
});

it('builds menu tree rows with indent/outdent/move capabilities and maps item payloads', function (): void {
    $home = new CmsMenuItemData(
        id: 10, menuId: 5, parentId: null, position: 0, label: 'Home',
        pageId: 1, url: null, target: MenuTarget::Self, icon: null, isVisible: true, updatedAt: null,
    );
    $docs = new CmsMenuItemData(
        id: 11, menuId: 5, parentId: null, position: 1, label: 'Docs',
        pageId: null, url: '/docs', target: MenuTarget::Blank, icon: null, isVisible: true, updatedAt: null,
    );

    $rows = MenuTreeMapper::buildTreeRows([$home, $docs], maxDepth: 2);
    $pagePayload = MenuFormMapper::toUpdateItemPayload([
        'label' => 'Home', 'destination_type' => 'page', 'page_id' => '1', 'url' => 'https://ignored.test',
    ]);

    expect($rows[0]['can_indent'])->toBeFalse()
        ->and($rows[0]['can_move_down'])->toBeTrue()
        ->and($rows[1]['can_indent'])->toBeTrue()
        ->and($rows[1]['can_outdent'])->toBeFalse()
        ->and($pagePayload['page_id'])->toBe(1)
        ->and($pagePayload['url'])->toBeNull();
});

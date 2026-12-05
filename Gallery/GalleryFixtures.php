<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Gallery;

use Studeo\CmsInertiaVue\Support\TimelineViewHelper;

/**
 * Deterministic showcase payloads for the local/testing CMS Inertia Vue gallery.
 */
final class GalleryFixtures
{
    /**
     * @return array<string, mixed>
     */
    public static function timelinePayload(): array
    {
        return TimelineViewHelper::normalizePayload([
            'title' => 'Project Delivery Schedule',
            'subtitle' => 'Illustrative 24-month EPC execution timeline',
            'first_column_label' => 'Workstream',
            'columns' => ['Q1–Q2', 'Q3–Q4', 'Q5–Q6', 'Q7–Q8'],
            'rows' => [
                ['position' => 0, 'label' => 'Permitting & Interconnection', 'start_pct' => 0.0, 'length_pct' => 30.0, 'emphasis' => 'critical'],
                ['position' => 1, 'label' => 'Equipment Procurement', 'start_pct' => 20.0, 'length_pct' => 45.0, 'emphasis' => 'normal'],
                ['position' => 2, 'label' => 'Civil & Substation Build', 'start_pct' => 40.0, 'length_pct' => 45.0, 'emphasis' => 'critical'],
                ['position' => 3, 'label' => 'Commissioning & COD', 'start_pct' => 75.0, 'length_pct' => 25.0, 'emphasis' => 'normal'],
            ],
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function adminPages(): array
    {
        return [
            ['id' => 1, 'depth' => 0, 'is_home' => true, 'title' => 'Home', 'uri_path' => '/', 'status' => 'published', 'visibility' => 'public'],
            ['id' => 2, 'depth' => 0, 'is_home' => false, 'title' => 'Solutions', 'uri_path' => '/solutions', 'status' => 'published', 'visibility' => 'public'],
            ['id' => 3, 'depth' => 1, 'is_home' => false, 'title' => 'Microgrids', 'uri_path' => '/solutions/microgrids', 'status' => 'draft', 'visibility' => 'restricted'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function adminFragments(): array
    {
        return [
            ['key' => 'footer', 'name' => 'Site Footer', 'blueprint_key' => 'site.footer', 'is_enabled' => true],
            ['key' => 'legal-notice', 'name' => 'Legal Notice', 'blueprint_key' => 'site.legal', 'is_enabled' => false],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function adminRedirects(): array
    {
        return [
            ['source_path' => 'legacy-about', 'target_url' => '/about', 'status_code' => 301, 'is_active' => true, 'hits' => 42],
            ['source_path' => 'campaign', 'target_url' => '/contact', 'status_code' => 302, 'is_active' => false, 'hits' => 5],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function adminMenus(): array
    {
        return [
            ['key' => 'primary_nav', 'name' => 'Primary Navigation', 'max_root_items' => 6, 'max_depth' => 2, 'is_enabled' => true],
            ['key' => 'footer_links', 'name' => 'Footer Links', 'max_root_items' => 4, 'max_depth' => 1, 'is_enabled' => true],
        ];
    }
}

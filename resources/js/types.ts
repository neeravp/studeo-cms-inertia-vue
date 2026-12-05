import type {
    ContentBlockPayload,
    ContentDocumentPayload,
    ContentEditableFieldsMap,
    ContentEditorEndpoints,
    ContentEditorPresets,
    ContentSectionPolicy,
} from '@studeo/content-inertia-vue';

export interface CmsSelectOption {
    value: string;
    label: string;
}

export interface CmsCapabilities {
    canCreatePage: boolean;
    canUpdatePage: boolean;
    canPublishPage: boolean;
    canDeletePage: boolean;
    canCreateFragment: boolean;
    canUpdateFragment: boolean;
    canDeleteFragment: boolean;
    canManageRedirects: boolean;
    canCreateMenu: boolean;
    canUpdateMenu: boolean;
    canDeleteMenu: boolean;
}

export interface CmsRoutes {
    pagesIndex: string;
    pagesStore: string;
    fragmentsIndex: string;
    fragmentsStore: string;
    redirectsIndex: string;
    redirectsStore: string;
    menusIndex?: string;
    menusStore?: string;
}

export interface CmsFlash {
    status: string | null;
    error: string | null;
}

export interface CmsShellProps {
    activeSection: string;
    menusEnabled: boolean;
    structureFrozen: boolean;
    timelineEnabled: boolean;
    capabilities: CmsCapabilities;
    routes: CmsRoutes;
    flash: CmsFlash;
}

export interface CmsPageRow {
    id: number;
    parent_id: number | string | null;
    position: number;
    depth: number;
    has_children: boolean;
    can_move_up: boolean;
    can_move_down: boolean;
    is_home: boolean;
    title: string;
    slug: string;
    subtitle: string;
    template: string;
    blueprint_key: string;
    uri_path: string;
    status: string;
    visibility: string;
    access_policy_key: string;
    unauthorized_redirect: string;
    is_in_sitemap: boolean;
    published_at: string;
    unpublished_at: string;
    seo_title: string;
    seo_description: string;
    seo_robots: string;
    og_image_url: string;
    og_image_alt: string;
}

export interface CmsSeoPreview {
    title: string;
    description: string;
    canonical_url: string;
    robots: string;
    is_public: boolean;
    has_json_ld: boolean;
}

export interface CmsFragmentRow {
    id: number;
    key: string;
    name: string;
    description: string;
    blueprint_key: string;
    is_enabled: boolean;
}

export interface CmsRedirectRow {
    id: number;
    source_path: string;
    target_url: string;
    status_code: number;
    is_active: boolean;
    hits: number;
}

export interface CmsMenuSummary {
    id: number;
    key: string;
    name: string;
    description: string;
    max_root_items: number | null;
    max_depth: number;
    is_enabled: boolean;
    item_count: number;
    root_item_count: number;
}

export interface CmsMenuItemRow {
    id: number;
    parent_id: number | null;
    position: number;
    depth: number;
    indent: number;
    has_children: boolean;
    can_move_up: boolean;
    can_move_down: boolean;
    can_indent: boolean;
    can_outdent: boolean;
    label: string;
    destination_type: 'page' | 'url';
    destination: string;
    page_id: number | null;
    url: string;
    target: '_self' | '_blank';
    icon: string;
    is_visible: boolean;
}

export interface CmsMenuWorkspace {
    menu: CmsMenuSummary;
    items: CmsMenuItemRow[];
    parentItemOptions: CmsSelectOption[];
    pageOptions: CmsSelectOption[];
}

export type CmsTimelineEmphasis = 'normal' | 'critical';

export interface CmsTimelineRow {
    position: number;
    label: string;
    start_pct: number;
    length_pct: number;
    emphasis: CmsTimelineEmphasis;
}

export interface CmsTimelinePayload {
    title: string;
    subtitle: string;
    first_column_label: string;
    columns: string[];
    rows: CmsTimelineRow[];
}

export interface CmsEditorProps {
    document: ContentDocumentPayload | null;
    editable: boolean;
    has_draft?: boolean;
    has_published?: boolean;
    section_policies?: Record<string, ContentSectionPolicy>;
    editable_fields?: Partial<ContentEditableFieldsMap>;
    abilities?: Record<string, boolean>;
    endpoints?: Partial<ContentEditorEndpoints>;
    presets?: ContentEditorPresets;
    block_types?: string[];
    embeds_enabled?: boolean;
    hide_empty_article_controls?: boolean;
    hide_empty_section_controls?: boolean;
    upload_max_kb?: number;
    list_max_depth?: number;
}

export type CmsTimelineBlockInput = ContentBlockPayload;

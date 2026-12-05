import type { ContentRenderersRegistry } from '@studeo/content-inertia-vue';
import type { DefineComponent } from 'vue';

import FragmentEditor from './Pages/Cms/FragmentEditor.vue';
import Fragments from './Pages/Cms/Fragments.vue';
import Gallery from './Pages/Cms/Gallery.vue';
import Menus from './Pages/Cms/Menus.vue';
import PageEditor from './Pages/Cms/PageEditor.vue';
import Pages from './Pages/Cms/Pages.vue';
import Redirects from './Pages/Cms/Redirects.vue';
import CmsAdminLayout from './components/CmsAdminLayout.vue';
import CmsMenuItemsPanel from './components/CmsMenuItemsPanel.vue';
import CmsTimelineBlock from './components/CmsTimelineBlock.vue';
import CmsTimelineEditor from './components/CmsTimelineEditor.vue';

export type CmsPageComponent = DefineComponent<Record<string, unknown>, Record<string, unknown>, unknown>;

export const cmsPages: Record<string, CmsPageComponent> = {
    Pages: Pages as unknown as CmsPageComponent,
    PageEditor: PageEditor as unknown as CmsPageComponent,
    Fragments: Fragments as unknown as CmsPageComponent,
    FragmentEditor: FragmentEditor as unknown as CmsPageComponent,
    Redirects: Redirects as unknown as CmsPageComponent,
    Menus: Menus as unknown as CmsPageComponent,
    Gallery: Gallery as unknown as CmsPageComponent,
};

export function resolveCmsPage(name: string, prefix = 'Cms/'): CmsPageComponent {
    const normalizedPrefix = prefix.endsWith('/') ? prefix : `${prefix}/`;
    const key = name.startsWith(normalizedPrefix) ? name.slice(normalizedPrefix.length) : name;
    const page = cmsPages[key];

    if (page === undefined) {
        throw new Error(`Unknown CMS page [${name}].`);
    }

    return page;
}

export const cmsContentRenderers: ContentRenderersRegistry = {
    blocks: {
        timeline: CmsTimelineBlock as unknown as NonNullable<ContentRenderersRegistry['blocks']>[string],
    },
    blockEditors: {
        timeline: CmsTimelineEditor as unknown as NonNullable<ContentRenderersRegistry['blockEditors']>[string],
    },
};

export {
    CmsAdminLayout,
    CmsMenuItemsPanel,
    CmsTimelineBlock,
    CmsTimelineEditor,
    FragmentEditor,
    Fragments,
    Gallery,
    Menus,
    PageEditor,
    Pages,
    Redirects,
};

export { clampLength, formatPercent, normalizeEmphasis, normalizeTimelinePayload } from './timeline';
export type * from './types';

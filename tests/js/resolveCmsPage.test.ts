import { expect, test } from 'vitest';

import {
    CmsTimelineBlock,
    CmsTimelineEditor,
    cmsContentRenderers,
    cmsPages,
    resolveCmsPage,
} from '../../resources/js/index';

test('resolveCmsPage resolves default and custom prefixes and exposes timeline renderers', () => {
    expect(resolveCmsPage('Cms/Pages')).toBe(cmsPages.Pages);
    expect(resolveCmsPage('Pages')).toBe(cmsPages.Pages);
    expect(resolveCmsPage('Cms/Menus')).toBe(cmsPages.Menus);
    expect(resolveCmsPage('Custom/Gallery', 'Custom/')).toBe(cmsPages.Gallery);
    expect(() => resolveCmsPage('Cms/Missing')).toThrow('Unknown CMS page [Cms/Missing].');

    expect(cmsContentRenderers.blocks?.timeline).toBe(CmsTimelineBlock);
    expect(cmsContentRenderers.blockEditors?.timeline).toBe(CmsTimelineEditor);
});

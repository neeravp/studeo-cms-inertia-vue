import { mount } from '@vue/test-utils';
import { describe, expect, test, vi } from 'vitest';
import { h, type VNode } from 'vue';

vi.mock('@inertiajs/vue3', () => ({
    Head: () => null,
    Link: (
        props: { href: string },
        ctx: { attrs: Record<string, unknown>; slots: { default?: () => VNode[] } },
    ) => h('a', { ...ctx.attrs, href: props.href }, ctx.slots.default ? ctx.slots.default() : []),
    router: {
        get: vi.fn(),
        post: vi.fn(),
        delete: vi.fn(),
    },
    usePage: () => ({ props: { errors: {} } }),
    useForm: (initial: Record<string, unknown>) => ({
        ...initial,
        errors: {},
        processing: false,
        reset: vi.fn(),
        clearErrors: vi.fn(),
        post: vi.fn(),
        patch: vi.fn(),
    }),
}));

import { CmsAdminLayout, PageEditor, Pages } from '../../resources/js/index';
import type { CmsShellProps } from '../../resources/js/types';

function makeShell(overrides?: Partial<CmsShellProps>): CmsShellProps {
    return {
        activeSection: 'pages',
        menusEnabled: true,
        structureFrozen: false,
        timelineEnabled: true,
        capabilities: {
            canCreatePage: true,
            canUpdatePage: true,
            canPublishPage: true,
            canDeletePage: true,
            canCreateFragment: true,
            canUpdateFragment: true,
            canDeleteFragment: true,
            canManageRedirects: true,
            canCreateMenu: true,
            canUpdateMenu: true,
            canDeleteMenu: true,
        },
        routes: {
            pagesIndex: '/admin/cms/pages',
            pagesStore: '/admin/cms/pages',
            fragmentsIndex: '/admin/cms/fragments',
            fragmentsStore: '/admin/cms/fragments',
            redirectsIndex: '/admin/cms/redirects',
            redirectsStore: '/admin/cms/redirects',
            menusIndex: '/admin/cms/menus',
            menusStore: '/admin/cms/menus',
        },
        flash: { status: null, error: null },
        ...overrides,
    };
}

describe('CmsInertiaVue admin Vue screens', () => {
    test('hides Menus nav item when menusEnabled is false', () => {
        const wrapper = mount(CmsAdminLayout, {
            props: {
                shell: makeShell({
                    menusEnabled: false,
                    routes: {
                        pagesIndex: '/admin/cms/pages',
                        pagesStore: '/admin/cms/pages',
                        fragmentsIndex: '/admin/cms/fragments',
                        fragmentsStore: '/admin/cms/fragments',
                        redirectsIndex: '/admin/cms/redirects',
                        redirectsStore: '/admin/cms/redirects',
                    },
                }),
            },
        });

        expect(wrapper.find('[data-cms-nav="pages"]').exists()).toBe(true);
        expect(wrapper.find('[data-cms-nav="menus"]').exists()).toBe(false);
    });

    test('keeps sibling page Up/Down buttons active under structure freeze while hiding create/delete and locking structural inputs', async () => {
        const shell = makeShell({
            structureFrozen: true,
            capabilities: {
                canCreatePage: false,
                canUpdatePage: true,
                canPublishPage: true,
                canDeletePage: false,
                canCreateFragment: false,
                canUpdateFragment: true,
                canDeleteFragment: false,
                canManageRedirects: true,
                canCreateMenu: false,
                canUpdateMenu: true,
                canDeleteMenu: false,
            },
        });

        const wrapper = mount(Pages, {
            props: {
                rows: [
                    {
                        id: 1, parent_id: null, position: 0, depth: 0, has_children: false,
                        can_move_up: false, can_move_down: true, is_home: true, title: 'Home',
                        slug: 'home', subtitle: '', template: '', blueprint_key: '', uri_path: '/',
                        status: 'published', visibility: 'public', access_policy_key: '',
                        unauthorized_redirect: '', is_in_sitemap: true, published_at: '', unpublished_at: '',
                        seo_title: '', seo_description: '', seo_robots: '', og_image_url: '', og_image_alt: '',
                    },
                    {
                        id: 2, parent_id: null, position: 1, depth: 0, has_children: false,
                        can_move_up: true, can_move_down: false, is_home: false, title: 'About',
                        slug: 'about', subtitle: '', template: '', blueprint_key: '', uri_path: '/about',
                        status: 'draft', visibility: 'public', access_policy_key: '',
                        unauthorized_redirect: '', is_in_sitemap: true, published_at: '', unpublished_at: '',
                        seo_title: '', seo_description: '', seo_robots: '', og_image_url: '', og_image_alt: '',
                    },
                ],
                parentOptions: [],
                blueprintOptions: [],
                statusOptions: [{ value: 'draft', label: 'Draft' }, { value: 'published', label: 'Published' }],
                visibilityOptions: [{ value: 'public', label: 'Public' }],
                statusFilter: '',
                selectedSeoPreview: null,
                shell,
                title: 'Pages — CMS',
                robots: 'noindex, nofollow',
            },
        });

        expect(wrapper.find('[data-cms-structure-frozen-notice]').exists()).toBe(true);
        expect(wrapper.find('[data-cms-pages-create]').exists()).toBe(false);
        expect(wrapper.find('[data-cms-page-delete="2"]').exists()).toBe(false);

        const moveUp = wrapper.find('[data-cms-page-move-up="2"]');
        expect(moveUp.exists()).toBe(true);
        expect(moveUp.attributes('disabled')).toBeUndefined();

        await wrapper.find('[data-cms-page-edit="2"]').trigger('click');
        expect(wrapper.find('[data-cms-page-slug-input]').attributes('disabled')).toBeDefined();
    });

    test('renders fail-closed unauthorized alert on PageEditor when contentAuthorized is false', () => {
        const wrapper = mount(PageEditor, {
            props: {
                page: { id: 1, title: 'Home' },
                pageTitle: 'Home',
                pageUriPath: '/',
                pageStatus: 'draft',
                seoPreview: null,
                contentAuthorized: false,
                editor: null,
                backUrl: '/admin/cms/pages',
                shell: makeShell(),
                title: 'Edit Home — CMS',
                robots: 'noindex, nofollow',
            },
        });

        expect(wrapper.find('[data-cms-content-unauthorized]').exists()).toBe(true);
    });
});

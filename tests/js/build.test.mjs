// @vitest-environment node
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

import { beforeAll, expect, test } from 'vitest';

const root = path.resolve(import.meta.dirname, '../..');
const fresh = 'build/dist-check';

function filesOf(folder) {
    const base = path.join(root, folder);

    return fs.readdirSync(base, { recursive: true, withFileTypes: true })
        .filter((entry) => entry.isFile())
        .map((entry) => path.relative(base, path.join(entry.parentPath, entry.name)))
        .sort();
}

beforeAll(() => {
    fs.rmSync(path.join(root, fresh), { recursive: true, force: true });
    execFileSync('node', ['bin/build.mjs', fresh], { cwd: root, stdio: 'pipe' });
}, 120000);

test('build emits JS bundle and TypeScript declaration files', () => {
    const files = filesOf(fresh);
    const expectedDeclarations = [
        'index.js',
        'index.d.ts',
        'timeline.d.ts',
        'types.d.ts',
        path.join('components', 'CmsAdminLayout.vue.d.ts'),
        path.join('components', 'CmsMenuItemsPanel.vue.d.ts'),
        path.join('components', 'CmsTimelineBlock.vue.d.ts'),
        path.join('components', 'CmsTimelineEditor.vue.d.ts'),
        path.join('Pages', 'Cms', 'FragmentEditor.vue.d.ts'),
        path.join('Pages', 'Cms', 'Fragments.vue.d.ts'),
        path.join('Pages', 'Cms', 'Gallery.vue.d.ts'),
        path.join('Pages', 'Cms', 'Menus.vue.d.ts'),
        path.join('Pages', 'Cms', 'PageEditor.vue.d.ts'),
        path.join('Pages', 'Cms', 'Pages.vue.d.ts'),
        path.join('Pages', 'Cms', 'Redirects.vue.d.ts'),
    ];

    for (const file of expectedDeclarations) {
        expect(files).toContain(file);
    }
});

test('dist bundle keeps vue, @inertiajs/vue3, @studeo/vue-ui, and @studeo/content-inertia-vue strictly external (Option P1)', () => {
    const bundle = fs.readFileSync(path.join(root, fresh, 'index.js'), 'utf8');

    expect(bundle).toMatch(/from\s+["']vue["']/);
    expect(bundle).toMatch(/from\s+["']@inertiajs\/vue3["']/);
    expect(bundle).toMatch(/from\s+["']@studeo\/vue-ui["']/);
    expect(bundle).toMatch(/from\s+["']@studeo\/content-inertia-vue["']/);
    expect(bundle).not.toContain('__v_isVNode');
    expect(bundle).not.toContain('createInertiaApp');
    expect(bundle).not.toContain('data-studeo-heading');
    expect(bundle).not.toContain('ContentDraftBar');
});

test('committed dist matches a clean rebuild byte-for-byte', () => {
    expect(filesOf('dist')).toEqual(filesOf(fresh));

    for (const file of filesOf(fresh)) {
        const committed = fs.readFileSync(path.join(root, 'dist', file), 'utf8');
        expect(committed, file).toBe(fs.readFileSync(path.join(root, fresh, file), 'utf8'));
    }
});

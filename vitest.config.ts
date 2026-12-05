import { resolve } from 'node:path';

import vue from '@vitejs/plugin-vue';
import { configDefaults, defineConfig } from 'vitest/config';

export default defineConfig({
    plugins: [vue()],
    resolve: {
        preserveSymlinks: true,
        alias: {
            vue: resolve(import.meta.dirname, 'node_modules/vue/dist/vue.runtime.esm-bundler.js'),
            '@inertiajs/vue3': resolve(import.meta.dirname, 'node_modules/@inertiajs/vue3/dist/index.esm.js'),
            '@studeo/vue-ui': resolve(import.meta.dirname, 'vendor/studeo/vue-ui/dist/index.js'),
            '@studeo/content-inertia-vue': resolve(import.meta.dirname, 'vendor/studeo/content-inertia-vue/dist/index.js'),
        },
    },
    test: {
        environment: 'happy-dom',
        include: ['tests/js/**/*.test.{ts,mjs}'],
        exclude: [...configDefaults.exclude],
    },
});

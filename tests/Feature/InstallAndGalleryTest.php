<?php

declare(strict_types=1);

use Illuminate\Container\Container;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Routing\Router;
use Illuminate\Testing\PendingCommand;
use Inertia\Testing\AssertableInertia;
use Studeo\CmsInertiaVue\CmsInertiaVueServiceProvider;
use Studeo\CmsInertiaVue\Install\HostAssets;

use function Pest\Laravel\artisan;
use function Pest\Laravel\get;

it('refuses cms-inertia-vue:install in production', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');

    $prodCommand = artisan('cms-inertia-vue:install', ['--no-interaction' => true]);
    expect($prodCommand)->toBeInstanceOf(PendingCommand::class);
    /** @var PendingCommand $prodCommand */
    $prodCommand->assertFailed()
        ->expectsOutputToContain('production environment');
});

it('reports host asset guidance in testing without writing host files', function (): void {
    $files = new Filesystem;
    $tempRoot = sys_get_temp_dir().'/cms-inertia-host-'.uniqid('', true);
    $files->makeDirectory("{$tempRoot}/resources/css", 0755, true);
    $files->makeDirectory("{$tempRoot}/resources/js", 0755, true);
    $files->put("{$tempRoot}/package.json", json_encode(['devDependencies' => ['tailwindcss' => '^3.4.0']], JSON_THROW_ON_ERROR));
    $files->put("{$tempRoot}/vite.config.js", "export default { plugins: [] };\n");
    $files->put("{$tempRoot}/resources/css/app.css", "@import 'tailwindcss';\n");
    $files->put("{$tempRoot}/resources/js/app.js", "// existing\n");

    try {
        $assets = new HostAssets($files, $tempRoot);

        expect($assets->packageWarnings())->not->toBeEmpty()
            ->and($assets->entriesWarning())->toContain('vite.config.js should alias')
            ->and($assets->files()[0]->missing())->toContain('@import "../../vendor/studeo/cms-inertia-vue/resources/css/cms-inertia-vue.css";')
            ->and($assets->files()[0]->missing())->toContain('@source "../../vendor/studeo/vue-ui/dist/index.js";')
            ->and($assets->files()[0]->missing())->not->toContain('@source "../../vendor/studeo/vue-ui/components";')
            ->and($assets->files()[1]->missing())->toContain("import { resolveCmsPage, cmsContentRenderers } from '@studeo/cms-inertia-vue';");

        app()->instance(HostAssets::class, $assets);

        $testingCommand = artisan('cms-inertia-vue:install', ['--no-interaction' => true]);
        expect($testingCommand)->toBeInstanceOf(PendingCommand::class);
        /** @var PendingCommand $testingCommand */
        $testingCommand->assertSuccessful()
            ->expectsOutputToContain('cms:install --frontend=inertia')
            ->expectsOutputToContain('content-inertia-vue:install')
            ->expectsOutputToContain('@source "../../vendor/studeo/vue-ui/dist/index.js";')
            ->expectsOutputToContain("'@studeo/vue-ui': fileURLToPath(new URL('./vendor/studeo/vue-ui/dist/index.js', import.meta.url))");

        expect($files->get("{$tempRoot}/resources/css/app.css"))->toBe("@import 'tailwindcss';\n");
    } finally {
        $files->deleteDirectory($tempRoot);
    }
});

it('serves the gallery with noindex header in testing and does not register it when booting in production', function (): void {
    get('/cms-inertia-vue-gallery')
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Gallery')
            ->has('timelinePayload.rows', 4)
            ->where('robots', 'noindex, nofollow'),
        );

    $previousContainer = Container::getInstance();
    $config = clone app('config');
    $events = app('events');
    $files = app('files');

    $prodApp = new Application(dirname(__DIR__, 2));
    $prodApp->instance('config', $config);
    $prodApp->instance('files', $files);
    $prodApp->instance('env', 'production');
    $prodRouter = new Router($events, $prodApp);
    $prodApp->instance('router', $prodRouter);

    try {
        $provider = new CmsInertiaVueServiceProvider($prodApp);
        $provider->register();
        $provider->boot();

        expect($prodRouter->getRoutes()->getByName('cms-inertia-vue.gallery'))->toBeNull();
    } finally {
        Container::setInstance($previousContainer);
    }
});

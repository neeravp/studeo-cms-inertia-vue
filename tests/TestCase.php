<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;
use Inertia\ServiceProvider as InertiaServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RuntimeException;
use Studeo\Cms\Cms;
use Studeo\Cms\CmsServiceProvider;
use Studeo\CmsInertiaVue\CmsInertiaVueServiceProvider;
use Studeo\CmsInertiaVue\Tests\Support\TestDatabase;
use Studeo\Content\Content;
use Studeo\Content\ContentServiceProvider;
use Studeo\ContentInertiaVue\ContentInertiaVueServiceProvider;
use Studeo\Images\ImagesServiceProvider;
use Studeo\Seo\SeoServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    private string $hotFile = '';

    protected function setUp(): void
    {
        Content::flushState();
        Cms::flushState();

        parent::setUp();

        $hotFile = tempnam(sys_get_temp_dir(), 'cms-inertia-vue-hot');

        if ($hotFile === false) {
            throw new RuntimeException('Unable to create temporary Vite hot file.');
        }

        $this->hotFile = $hotFile;
        file_put_contents($this->hotFile, 'http://localhost:5173');
        Vite::useHotFile($this->hotFile);
    }

    protected function tearDown(): void
    {
        if ($this->hotFile !== '') {
            @unlink($this->hotFile);
        }

        parent::tearDown();

        Content::flushState();
        Cms::flushState();
    }

    protected function getPackageProviders($app): array
    {
        return [
            InertiaServiceProvider::class,
            ImagesServiceProvider::class,
            SeoServiceProvider::class,
            ContentServiceProvider::class,
            ContentInertiaVueServiceProvider::class,
            CmsServiceProvider::class,
            CmsInertiaVueServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $connection = TestDatabase::connection();
        TestDatabase::assertSafe($connection['host'], $connection['database']);

        $app['config']->set('database.default', TestDatabase::driver());
        $app['config']->set('database.connections.'.TestDatabase::driver(), $connection);
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('app.url', 'https://example.test');
        $app['config']->set('inertia.testing.ensure_pages_exist', true);
        $app['config']->set('inertia.testing.page_paths', array_values(array_filter([
            realpath(__DIR__.'/../resources/js/Pages'),
            realpath(__DIR__.'/Support/Pages'),
        ], static fn (string|false $path): bool => is_string($path))));
    }

    /**
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing(): array
    {
        $paths = array_values(array_filter(
            [
                realpath(__DIR__.'/../vendor/studeo/content/database/migrations'),
                realpath(__DIR__.'/../vendor/studeo/cms/database/migrations'),
            ],
            static fn (string|false $path): bool => is_string($path),
        ));

        $options = [
            '--drop-views' => true,
        ];

        if ($paths !== []) {
            $options['--path'] = $paths;
            $options['--realpath'] = true;
        }

        if (TestDatabase::driver() === 'pgsql') {
            $options['--drop-types'] = true;
        }

        return $options;
    }
}

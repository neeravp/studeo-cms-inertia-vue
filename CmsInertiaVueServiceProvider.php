<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue;

use Illuminate\Support\ServiceProvider;
use Studeo\CmsInertiaVue\Console\InstallCommand;

/**
 * Registers Studeo CMS Inertia Vue configuration, views, translations, admin routes, installer, and gallery.
 */
final class CmsInertiaVueServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/cms-inertia-vue.php', 'cms-inertia-vue');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/resources/views', 'cms-inertia-vue');
        $this->loadTranslationsFrom(__DIR__.'/resources/lang', 'cms-inertia-vue');

        $this->publishes([
            __DIR__.'/config/cms-inertia-vue.php' => $this->app->configPath('cms-inertia-vue.php'),
        ], 'cms-inertia-vue-config');

        $this->registerAdminRoutes();
        $this->registerGalleryRoutes();

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
        }
    }

    private function registerAdminRoutes(): void
    {
        if (! $this->canRegisterAdminRoutes()) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/routes/admin.php');
    }

    private function registerGalleryRoutes(): void
    {
        if (! $this->canRegisterGalleryRoutes()) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/routes/gallery.php');
    }

    private function canRegisterAdminRoutes(): bool
    {
        return $this->hasRoutingSupport() && (bool) config('cms-inertia-vue.routes.enabled', true);
    }

    private function canRegisterGalleryRoutes(): bool
    {
        return $this->hasRoutingSupport() && $this->app->environment(['local', 'testing']);
    }

    private function hasRoutingSupport(): bool
    {
        return $this->app->bound('router') && $this->app->bound('files');
    }
}

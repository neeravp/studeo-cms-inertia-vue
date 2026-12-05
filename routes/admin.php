<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\CmsInertiaVue\Http\Controllers\AdminFragmentsController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminFragmentVisualEditorController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminMenuItemsController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminMenusController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminPagesController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminPageVisualEditorController;
use Studeo\CmsInertiaVue\Http\Controllers\AdminRedirectsController;
use Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsAuthorized;
use Studeo\CmsInertiaVue\Http\Middleware\EnsureCmsMenusEnabled;
use Studeo\CmsInertiaVue\Http\Middleware\UseCmsRootView;

$prefix = (string) config('cms-inertia-vue.routes.prefix', 'admin/cms');
$configured = config('cms-inertia-vue.routes.middleware', ['web']);
$middleware = [...(is_array($configured) ? $configured : ['web']), UseCmsRootView::class];
$namePrefix = (string) config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');

Route::middleware($middleware)
    ->prefix($prefix)
    ->name($namePrefix)
    ->group(function (): void {
        Route::get('/pages', [AdminPagesController::class, 'index'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageView->value)
            ->name('pages.index');
        Route::get('/pages/{pageId}/seo-preview', [AdminPagesController::class, 'seoPreview'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageView->value)
            ->name('pages.seo-preview');
        Route::post('/pages', [AdminPagesController::class, 'store'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageCreate->value)
            ->name('pages.store');
        Route::patch('/pages/{pageId}', [AdminPagesController::class, 'update'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageUpdate->value)
            ->name('pages.update');
        Route::post('/pages/{pageId}/move-up', [AdminPagesController::class, 'moveUp'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageUpdate->value)
            ->name('pages.move-up');
        Route::post('/pages/{pageId}/move-down', [AdminPagesController::class, 'moveDown'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageUpdate->value)
            ->name('pages.move-down');
        Route::post('/pages/{pageId}/publish', [AdminPagesController::class, 'publish'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PagePublish->value)
            ->name('pages.publish');
        Route::post('/pages/{pageId}/unpublish', [AdminPagesController::class, 'unpublish'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PagePublish->value)
            ->name('pages.unpublish');
        Route::delete('/pages/{pageId}', [AdminPagesController::class, 'destroy'])
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageDelete->value)
            ->name('pages.destroy');
        Route::get('/pages/{pageId}/edit', AdminPageVisualEditorController::class)
            ->whereNumber('pageId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::PageUpdate->value)
            ->name('pages.edit');

        Route::get('/fragments', [AdminFragmentsController::class, 'index'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentView->value)
            ->name('fragments.index');
        Route::post('/fragments', [AdminFragmentsController::class, 'store'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentCreate->value)
            ->name('fragments.store');
        Route::patch('/fragments/{fragmentId}', [AdminFragmentsController::class, 'update'])
            ->whereNumber('fragmentId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentUpdate->value)
            ->name('fragments.update');
        Route::post('/fragments/{fragmentId}/toggle', [AdminFragmentsController::class, 'toggle'])
            ->whereNumber('fragmentId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentUpdate->value)
            ->name('fragments.toggle');
        Route::delete('/fragments/{fragmentId}', [AdminFragmentsController::class, 'destroy'])
            ->whereNumber('fragmentId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentDelete->value)
            ->name('fragments.destroy');
        Route::get('/fragments/{fragmentId}/edit', AdminFragmentVisualEditorController::class)
            ->whereNumber('fragmentId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::FragmentUpdate->value)
            ->name('fragments.edit');

        Route::get('/redirects', [AdminRedirectsController::class, 'index'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::RedirectView->value)
            ->name('redirects.index');
        Route::post('/redirects', [AdminRedirectsController::class, 'store'])
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::RedirectManage->value)
            ->name('redirects.store');
        Route::patch('/redirects/{redirectId}', [AdminRedirectsController::class, 'update'])
            ->whereNumber('redirectId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::RedirectManage->value)
            ->name('redirects.update');
        Route::post('/redirects/{redirectId}/toggle', [AdminRedirectsController::class, 'toggle'])
            ->whereNumber('redirectId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::RedirectManage->value)
            ->name('redirects.toggle');
        Route::delete('/redirects/{redirectId}', [AdminRedirectsController::class, 'destroy'])
            ->whereNumber('redirectId')
            ->middleware(EnsureCmsAuthorized::class.':'.CmsAbility::RedirectManage->value)
            ->name('redirects.destroy');

        Route::get('/menus', [AdminMenusController::class, 'index'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuView->value])
            ->name('menus.index');
        Route::post('/menus', [AdminMenusController::class, 'store'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuCreate->value])
            ->name('menus.store');
        Route::patch('/menus/{menuId}', [AdminMenusController::class, 'update'])
            ->whereNumber('menuId')
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.update');
        Route::post('/menus/{menuId}/toggle', [AdminMenusController::class, 'toggle'])
            ->whereNumber('menuId')
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.toggle');
        Route::delete('/menus/{menuId}', [AdminMenusController::class, 'destroy'])
            ->whereNumber('menuId')
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuDelete->value])
            ->name('menus.destroy');

        Route::post('/menus/{menuId}/items', [AdminMenuItemsController::class, 'store'])
            ->whereNumber('menuId')
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.store');
        Route::patch('/menus/{menuId}/items/{itemId}', [AdminMenuItemsController::class, 'update'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.update');
        Route::post('/menus/{menuId}/items/{itemId}/move-up', [AdminMenuItemsController::class, 'moveUp'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.move-up');
        Route::post('/menus/{menuId}/items/{itemId}/move-down', [AdminMenuItemsController::class, 'moveDown'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.move-down');
        Route::post('/menus/{menuId}/items/{itemId}/indent', [AdminMenuItemsController::class, 'indent'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.indent');
        Route::post('/menus/{menuId}/items/{itemId}/outdent', [AdminMenuItemsController::class, 'outdent'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.outdent');
        Route::post('/menus/{menuId}/items/{itemId}/toggle', [AdminMenuItemsController::class, 'toggle'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.toggle');
        Route::delete('/menus/{menuId}/items/{itemId}', [AdminMenuItemsController::class, 'destroy'])
            ->whereNumber(['menuId', 'itemId'])
            ->middleware([EnsureCmsMenusEnabled::class, EnsureCmsAuthorized::class.':'.CmsAbility::MenuUpdate->value])
            ->name('menus.items.destroy');
    });

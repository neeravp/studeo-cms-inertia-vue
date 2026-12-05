<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Studeo\CmsInertiaVue\Gallery\GalleryController;
use Studeo\CmsInertiaVue\Http\Middleware\UseCmsRootView;

Route::middleware(['web', UseCmsRootView::class])
    ->get('/cms-inertia-vue-gallery', GalleryController::class)
    ->name('cms-inertia-vue.gallery');

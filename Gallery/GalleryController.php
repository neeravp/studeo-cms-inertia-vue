<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Gallery;

use Illuminate\Http\Request;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Renders the local/testing gallery showcasing the 'timeline' widget and CMS admin contracts.
 */
final class GalleryController
{
    public function __invoke(Request $request, CmsInertiaPage $pages): Response
    {
        $response = $pages->render(
            'Gallery',
            [
                'timelinePayload' => GalleryFixtures::timelinePayload(),
                'pagesFixture' => GalleryFixtures::adminPages(),
                'fragmentsFixture' => GalleryFixtures::adminFragments(),
                'redirectsFixture' => GalleryFixtures::adminRedirects(),
                'menusFixture' => GalleryFixtures::adminMenus(),
            ],
            __('cms-inertia-vue::cms.gallery.title'),
        )->toResponse($request);

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}

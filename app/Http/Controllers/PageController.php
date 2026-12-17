<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use App\Services\Cms\AboutPageService;
use App\Services\Cms\ContactPageService;
use App\Services\Cms\DefaultPageService;
use App\Services\Cms\HomePageService;
use App\Services\Cms\OurWorkPageService;
use App\Services\Cms\RestorationPageService;
use App\Services\Cms\RoofingPageService;
use App\Services\Cms\ServiceCategoryPageService;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(
        HomePageService $homePage,
        RoofingPageService $roofingPage,
        RestorationPageService $restorationPage
    ): Response {
        return Inertia::render('Home', [
            'heroBanner' => $homePage->heroBanner(),
            'ourApproach' => $homePage->ourApproach(),
            'roofingExpertise' => $roofingPage->expertiseIntro(),
            'featuredRoofing' => $roofingPage->featuredForHome(),
            'propertyDamage' => $homePage->propertyDamage(),
            'featuredRestoration' => $restorationPage->featuredForHome(),
            'whySanSouci' => $homePage->whySanSouci(),
            'beyondTheRoof' => $homePage->beyondTheRoof(),
            'selectedWork' => $homePage->selectedWork(),
            'howProjectsWork' => $homePage->howProjectsWork(),
        ]);
    }

    public function roofing(RoofingPageService $roofingPage): Response
    {
        return Inertia::render('Roofing', $roofingPage->page());
    }

    public function siding(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('siding', $categories);
    }

    public function generalContracting(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('general-contracting', $categories);
    }

    public function newConstruction(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('new-construction', $categories);
    }

    public function remodeling(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('remodeling', $categories);
    }

    public function decks(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('decks', $categories);
    }

    public function restoration(RestorationPageService $restorationPage): Response
    {
        return Inertia::render('Restoration', $restorationPage->page());
    }

    public function snowRemoval(ServiceCategoryPageService $categories): Response
    {
        return $this->serviceCategory('snow-removal', $categories);
    }

    public function ourWork(OurWorkPageService $ourWork): Response
    {
        return Inertia::render('OurWork', $ourWork->page(
            request()->string('category')->toString() ?: 'all'
        ));
    }

    public function about(AboutPageService $about): Response
    {
        return Inertia::render('About', $about->page());
    }

    public function contact(ContactPageService $contact): Response
    {
        return Inertia::render('Contact', $contact->page());
    }

    public function privacy(): Response
    {
        return Inertia::render('Privacy');
    }

    public function show(
        string $slug,
        DefaultPageService $defaultPages,
        HomePageService $homePage,
        AboutPageService $aboutPage,
        ContactPageService $contactPage,
        OurWorkPageService $ourWorkPage,
        RoofingPageService $roofingPage,
        RestorationPageService $restorationPage,
    ): Response {
        $page = CmsPage::query()->active()->where('slug', $slug)->first();
        if (! $page) {
            abort(404);
        }

        // Canonical slugs keep their dedicated routes; this handles cloned template pages.
        if (in_array($slug, ['home', 'about', 'contact', 'our-work', 'roofing', 'restoration', 'privacy'], true)) {
            abort(404);
        }

        if ($page->template === 'home') {
            $home = $homePage->using($page);

            return Inertia::render('Home', [
                'heroBanner' => $home->heroBanner(),
                'ourApproach' => $home->ourApproach(),
                'roofingExpertise' => $roofingPage->expertiseIntro(),
                'featuredRoofing' => $roofingPage->featuredForHome(),
                'propertyDamage' => $home->propertyDamage(),
                'featuredRestoration' => $restorationPage->featuredForHome(),
                'whySanSouci' => $home->whySanSouci(),
                'beyondTheRoof' => $home->beyondTheRoof(),
                'selectedWork' => $home->selectedWork(),
                'howProjectsWork' => $home->howProjectsWork(),
            ]);
        }

        if ($page->template === 'about') {
            return Inertia::render('About', $aboutPage->using($page)->page());
        }

        if ($page->template === 'contact') {
            return Inertia::render('Contact', $contactPage->using($page)->page());
        }

        if ($page->template === 'our-work') {
            return Inertia::render('OurWork', $ourWorkPage->using($page)->page(
                request()->string('category')->toString() ?: 'all'
            ));
        }

        if ($page->template === 'roofing') {
            return Inertia::render('Roofing', $roofingPage->using($page)->page());
        }

        if ($page->template === 'restoration') {
            return Inertia::render('Restoration', $restorationPage->using($page)->page());
        }

        $payload = $defaultPages->page($slug);
        if ($payload === null) {
            abort(404);
        }

        return Inertia::render('DefaultPage', $payload);
    }

    private function serviceCategory(string $slug, ServiceCategoryPageService $categories): Response
    {
        $page = $categories->page($slug);

        if ($page === null) {
            abort(404);
        }

        return Inertia::render('ServiceCategory', $page);
    }
}

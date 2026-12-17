<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCmsSectionRequest;
use App\Http\Requests\Admin\UpdateHeroBannerRequest;
use App\Http\Requests\Admin\UpdateOurApproachRequest;
use App\Http\Requests\Admin\UpdateRequestEstimateRequest;
use App\Http\Requests\Admin\UpdateRoofingExpertiseRequest;
use App\Http\Requests\Admin\UpdateRoofingListingsRequest;
use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\AttributeImageProcessor;
use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\AttributeSchema;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use App\Services\Cms\EstimateCtaContent;
use App\Services\Cms\HeroBannerContent;
use App\Services\Cms\HtmlSanitizer;
use App\Services\Cms\OurApproachContent;
use App\Services\Cms\PageMediaService;
use App\Services\Cms\PropertyDamageContent;
use App\Services\Cms\RestorationCtaContent;
use App\Services\Cms\RestorationHeroContent;
use App\Services\Cms\RestorationListingsContent;
use App\Services\Cms\BeyondTheRoofContent;
use App\Services\Cms\AboutHeroContent;
use App\Services\Cms\AboutIntroContent;
use App\Services\Cms\AboutLogoContent;
use App\Services\Cms\AboutValuesContent;
use App\Services\Cms\ContactContent;
use App\Services\Cms\DefaultPageService;
use App\Services\Cms\HowProjectsWorkContent;
use App\Services\Cms\OurWorkGalleryContent;
use App\Services\Cms\OurWorkHeroContent;
use App\Services\Cms\OurWorkStoryContent;
use App\Services\Cms\SelectedWorkContent;
use App\Services\Cms\WhySanSouciContent;
use App\Services\Cms\RoofingCtaContent;
use App\Services\Cms\RoofingExpertiseContent;
use App\Services\Cms\RoofingFaqContent;
use App\Services\Cms\RoofingHeroContent;
use App\Services\Cms\RoofingListingsContent;
use App\Services\Cms\RoofingProjectsContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    public function index(Request $request, CmsPage $page): View
    {
        return view('screens.admin.pages.sections.index', [
            'page' => $page,
            'sections' => $page->sections()
                ->ordered()
                ->get(),
            'hasHeroBanner' => $page->slug === 'home' && $page->sections()->where('slug', 'hero-banner')->exists(),
            'hasOurApproach' => $page->slug === 'home' && $page->sections()->where('slug', 'our-approach')->exists(),
            'hasRoofingExpertise' => $page->slug === 'home' && $page->sections()->where('slug', 'roofing-expertise')->exists(),
            'hasPropertyDamage' => $page->slug === 'home' && $page->sections()->where('slug', 'property-damage-restoration')->exists(),
            'hasWhySanSouci' => $page->slug === 'home' && $page->sections()->where('slug', 'why-san-souci')->exists(),
            'hasBeyondTheRoof' => $page->slug === 'home' && $page->sections()->where('slug', 'beyond-the-roof')->exists(),
            'hasSelectedWork' => $page->slug === 'home' && $page->sections()->where('slug', 'selected-work')->exists(),
            'hasHowProjectsWork' => $page->slug === 'home' && $page->sections()->where('slug', 'how-projects-work')->exists(),
            'hasRoofingListings' => $page->slug === 'roofing' && $page->sections()->where('slug', 'roofing-listings')->exists(),
            'hasRoofingHero' => $page->slug === 'roofing' && $page->sections()->where('slug', 'roofing-hero')->exists(),
            'hasRoofingProjects' => $page->slug === 'roofing' && $page->sections()->where('slug', 'roofing-projects')->exists(),
            'hasRoofingFaq' => $page->slug === 'roofing' && $page->sections()->where('slug', 'roofing-faq')->exists(),
            'hasRoofingCta' => $page->slug === 'roofing' && $page->sections()->where('slug', 'roofing-cta')->exists(),
            'hasRestorationHero' => $page->slug === 'restoration' && $page->sections()->where('slug', 'restoration-hero')->exists(),
            'hasRestorationListings' => $page->slug === 'restoration' && $page->sections()->where('slug', 'restoration-listings')->exists(),
            'hasRestorationCta' => $page->slug === 'restoration' && $page->sections()->where('slug', 'restoration-cta')->exists(),
            'hasRequestEstimate' => $page->slug === 'repeated-sections' && $page->sections()->where('slug', 'request-an-estimate')->exists(),
            'hasOurWorkHero' => $page->slug === 'our-work' && $page->sections()->where('slug', 'our-work-hero')->exists(),
            'hasOurWorkGallery' => $page->slug === 'our-work' && $page->sections()->where('slug', 'our-work-gallery')->exists(),
            'hasOurWorkCommercial' => $page->slug === 'our-work' && $page->sections()->where('slug', 'our-work-commercial')->exists(),
            'hasOurWorkBarn' => $page->slug === 'our-work' && $page->sections()->where('slug', 'our-work-barn')->exists(),
            'hasAboutHero' => $page->slug === 'about' && $page->sections()->where('slug', 'about-hero')->exists(),
            'hasAboutIntro' => $page->slug === 'about' && $page->sections()->where('slug', 'about-intro')->exists(),
            'hasAboutValues' => $page->slug === 'about' && $page->sections()->where('slug', 'about-values')->exists(),
            'hasAboutLogo' => $page->slug === 'about' && $page->sections()->where('slug', 'about-logo')->exists(),
            'hasContactIntro' => $page->slug === 'contact' && $page->sections()->where('slug', 'contact-intro')->exists(),
            'hasDefaultHero' => $page->template === 'default' && $page->sections()->where('slug', 'hero-banner')->exists(),
            'hasPageBody' => $page->template === 'default' && $page->sections()->where('slug', 'page-body')->exists(),
            'isHome' => $page->slug === 'home',
            'isRoofing' => $page->slug === 'roofing',
            'isRestoration' => $page->slug === 'restoration',
            'isOurWork' => $page->slug === 'our-work',
            'isAbout' => $page->slug === 'about',
            'isContact' => $page->slug === 'contact',
            'isRepeatedSections' => $page->slug === 'repeated-sections',
            'isDefaultTemplate' => $page->template === 'default',
        ]);
    }

    public function storeDefaultHero(CmsPage $page, DefaultPageService $defaultPages): RedirectResponse
    {
        abort_unless($page->template === 'default', 404);
        $defaultPages->seedSections($page);

        $section = $page->sections()->where('slug', 'hero-banner')->firstOrFail();

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', 'Hero Banner ready.');
    }

    public function storePageBody(CmsPage $page, DefaultPageService $defaultPages): RedirectResponse
    {
        abort_unless($page->template === 'default', 404);
        $defaultPages->seedSections($page);

        $section = $page->sections()->where('slug', 'page-body')->firstOrFail();

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', 'Page Content ready.');
    }

    public function storeHeroBanner(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'hero-banner'],
            [
                'name' => 'Hero Banner',
                'type' => 'hero_banner',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => $this->defaultHeroSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = HeroBannerContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Hero Banner section created.' : 'Hero Banner already exists.');
    }

    public function storeOurApproach(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'our-approach'],
            [
                'name' => 'Our Approach',
                'type' => 'our_approach',
                'sort_order' => 2,
                'status' => 'active',
                'settings' => OurApproachContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = OurApproachContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Our Approach section created.' : 'Our Approach already exists.');
    }

    public function storeRoofingExpertise(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'roofing-expertise'],
            [
                'name' => 'Roofing Expertise',
                'type' => 'roofing_expertise',
                'sort_order' => 3,
                'status' => 'active',
                'settings' => RoofingExpertiseContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = RoofingExpertiseContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Roofing Expertise section created.' : 'Roofing Expertise already exists.');
    }

    public function storePropertyDamage(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'property-damage-restoration'],
            [
                'name' => 'Property Damage & Restoration',
                'type' => 'property_damage_restoration',
                'sort_order' => 4,
                'status' => 'active',
                'settings' => PropertyDamageContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = PropertyDamageContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Property Damage & Restoration section created.' : 'Property Damage & Restoration already exists.');
    }

    public function storeWhySanSouci(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'why-san-souci'],
            [
                'name' => 'Why San Souci',
                'type' => 'why_san_souci',
                'sort_order' => 5,
                'status' => 'active',
                'settings' => WhySanSouciContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = WhySanSouciContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Why San Souci section created.' : 'Why San Souci already exists.');
    }

    public function storeBeyondTheRoof(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'beyond-the-roof'],
            [
                'name' => 'Beyond the Roof',
                'type' => 'beyond_the_roof',
                'sort_order' => 6,
                'status' => 'active',
                'settings' => BeyondTheRoofContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = BeyondTheRoofContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Beyond the Roof section created.' : 'Beyond the Roof already exists.');
    }

    public function storeSelectedWork(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'selected-work'],
            [
                'name' => 'Selected Work',
                'type' => 'selected_work',
                'sort_order' => 7,
                'status' => 'active',
                'settings' => SelectedWorkContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = SelectedWorkContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Selected Work section created.' : 'Selected Work already exists.');
    }

    public function storeHowProjectsWork(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'home', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'how-projects-work'],
            [
                'name' => 'How Projects Work',
                'type' => 'how_projects_work',
                'sort_order' => 8,
                'status' => 'active',
                'settings' => HowProjectsWorkContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = HowProjectsWorkContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'How Projects Work section created.' : 'How Projects Work already exists.');
    }

    public function storeOurWorkHero(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'our-work',
            'our-work-hero',
            'Page Hero',
            'our_work_hero',
            1,
            OurWorkHeroContent::defaultSettings(),
            fn (array $settings) => OurWorkHeroContent::migrateSettings($settings),
            'Page Hero'
        );
    }

    public function storeOurWorkCommercial(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'our-work',
            'our-work-commercial',
            'Commercial Story',
            'our_work_story',
            2,
            OurWorkStoryContent::commercialDefaults(),
            fn (array $settings) => OurWorkStoryContent::migrateSettings($settings, OurWorkStoryContent::commercialDefaults()),
            'Commercial Story'
        );
    }

    public function storeOurWorkBarn(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'our-work',
            'our-work-barn',
            'Barn Story',
            'our_work_story',
            3,
            OurWorkStoryContent::barnDefaults(),
            fn (array $settings) => OurWorkStoryContent::migrateSettings($settings, OurWorkStoryContent::barnDefaults()),
            'Barn Story'
        );
    }

    public function storeOurWorkGallery(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'our-work',
            'our-work-gallery',
            'Project Gallery',
            'our_work_gallery',
            4,
            OurWorkGalleryContent::defaultSettings(),
            fn (array $settings) => OurWorkGalleryContent::migrateSettings($settings),
            'Project Gallery'
        );
    }

    public function storeAboutHero(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'about',
            'about-hero',
            'Page Hero',
            'about_hero',
            1,
            AboutHeroContent::defaultSettings(),
            fn (array $settings) => AboutHeroContent::migrateSettings($settings),
            'Page Hero'
        );
    }

    public function storeAboutIntro(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'about',
            'about-intro',
            'Who We Are',
            'about_intro',
            2,
            AboutIntroContent::defaultSettings(),
            fn (array $settings) => AboutIntroContent::migrateSettings($settings),
            'Who We Are'
        );
    }

    public function storeAboutValues(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'about',
            'about-values',
            'Values',
            'about_values',
            3,
            AboutValuesContent::defaultSettings(),
            fn (array $settings) => AboutValuesContent::migrateSettings($settings),
            'Values'
        );
    }

    public function storeAboutLogo(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'about',
            'about-logo',
            'Logo Band',
            'about_logo',
            4,
            AboutLogoContent::defaultSettings(),
            fn (array $settings) => AboutLogoContent::migrateSettings($settings),
            'Logo Band'
        );
    }

    public function storeContactIntro(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'contact',
            'contact-intro',
            'Contact Intro',
            'contact_intro',
            1,
            ContactContent::defaultSettings(),
            fn (array $settings) => ContactContent::migrateSettings($settings),
            'Contact Intro'
        );
    }

    public function storeRoofingListings(CmsPage $page): RedirectResponse
    {
        abort_unless($page->slug === 'roofing', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => 'roofing-listings'],
            [
                'name' => 'Roofing Listings',
                'type' => 'roofing_listings',
                'sort_order' => 2,
                'status' => 'active',
                'settings' => RoofingListingsContent::defaultSettings(),
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = RoofingListingsContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? 'Roofing Listings section created.' : 'Roofing Listings already exists.');
    }

    public function storeRoofingHero(CmsPage $page): RedirectResponse
    {
        return $this->storeRoofingTypedSection(
            $page,
            'roofing-hero',
            'Page Hero',
            'roofing_hero',
            1,
            RoofingHeroContent::defaultSettings(),
            fn (array $settings) => RoofingHeroContent::migrateSettings($settings),
            'Page Hero'
        );
    }

    public function storeRoofingProjects(CmsPage $page): RedirectResponse
    {
        return $this->storeRoofingTypedSection(
            $page,
            'roofing-projects',
            'Roofing Projects',
            'roofing_projects',
            3,
            RoofingProjectsContent::defaultSettings(),
            fn (array $settings) => RoofingProjectsContent::migrateSettings($settings),
            'Roofing Projects'
        );
    }

    public function storeRoofingFaq(CmsPage $page): RedirectResponse
    {
        return $this->storeRoofingTypedSection(
            $page,
            'roofing-faq',
            'Questions',
            'roofing_faq',
            4,
            RoofingFaqContent::defaultSettings(),
            fn (array $settings) => RoofingFaqContent::migrateSettings($settings),
            'Questions'
        );
    }

    public function storeRoofingCta(CmsPage $page): RedirectResponse
    {
        return $this->storeRoofingTypedSection(
            $page,
            'roofing-cta',
            'Estimate CTA',
            'roofing_cta',
            5,
            RoofingCtaContent::defaultSettings(),
            fn (array $settings) => RoofingCtaContent::migrateSettings($settings),
            'Estimate CTA'
        );
    }

    public function storeRestorationHero(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'restoration',
            'restoration-hero',
            'Page Hero',
            'restoration_hero',
            1,
            RestorationHeroContent::defaultSettings(),
            fn (array $settings) => RestorationHeroContent::migrateSettings($settings),
            'Page Hero'
        );
    }

    public function storeRestorationListings(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'restoration',
            'restoration-listings',
            'Service Listings',
            'restoration_listings',
            2,
            RestorationListingsContent::defaultSettings(),
            fn (array $settings) => RestorationListingsContent::migrateSettings($settings),
            'Service Listings'
        );
    }

    public function storeRestorationCta(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'restoration',
            'restoration-cta',
            'Estimate CTA',
            'restoration_cta',
            3,
            RestorationCtaContent::defaultSettings(),
            fn (array $settings) => RestorationCtaContent::migrateSettings($settings),
            'Estimate CTA'
        );
    }

    public function storeRequestEstimate(CmsPage $page): RedirectResponse
    {
        return $this->storeTypedPageSection(
            $page,
            'repeated-sections',
            'request-an-estimate',
            'Request an Estimate',
            'request_estimate',
            1,
            EstimateCtaContent::defaultSettings(),
            fn (array $settings) => EstimateCtaContent::migrateSettings($settings),
            'Request an Estimate'
        );
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $migrate
     * @param  array<string, mixed>  $defaults
     */
    private function storeTypedPageSection(
        CmsPage $page,
        string $pageSlug,
        string $slug,
        string $name,
        string $type,
        int $sortOrder,
        array $defaults,
        callable $migrate,
        string $label
    ): RedirectResponse {
        abort_unless($page->slug === $pageSlug, 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'type' => $type,
                'sort_order' => $sortOrder,
                'status' => 'active',
                'settings' => $defaults,
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = $migrate($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? "{$label} section created." : "{$label} already exists.");
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $migrate
     * @param  array<string, mixed>  $defaults
     */
    private function storeRoofingTypedSection(
        CmsPage $page,
        string $slug,
        string $name,
        string $type,
        int $sortOrder,
        array $defaults,
        callable $migrate,
        string $label
    ): RedirectResponse {
        abort_unless($page->slug === 'roofing', 404);

        $section = $page->sections()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'type' => $type,
                'sort_order' => $sortOrder,
                'status' => 'active',
                'settings' => $defaults,
            ]
        );

        if (! $section->wasRecentlyCreated) {
            $migrated = $migrate($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
            }
        }

        return redirect()
            ->route('admin.pages.sections.edit', [$page, $section])
            ->with('success', $section->wasRecentlyCreated ? "{$label} section created." : "{$label} already exists.");
    }

    public function edit(CmsPage $page, CmsPageSection $section): View
    {
        abort_unless($section->cms_page_id === $page->id, 404);

        if ($section->type === 'hero_banner' || $section->slug === 'hero-banner') {
            $migrated = HeroBannerContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
                $section->refresh();
            }

            return view('screens.admin.pages.sections.edit-hero-banner', compact('page', 'section'));
        }

        if ($section->type === 'our_approach' || $section->slug === 'our-approach') {
            $migrated = OurApproachContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
                $section->refresh();
            }

            return view('screens.admin.pages.sections.edit-our-approach', compact('page', 'section'));
        }

        if ($section->type === 'roofing_expertise' || $section->slug === 'roofing-expertise') {
            $migrated = RoofingExpertiseContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
                $section->refresh();
            }

            return view('screens.admin.pages.sections.edit-roofing-expertise', compact('page', 'section'));
        }

        if ($section->type === 'roofing_listings' || $section->slug === 'roofing-listings') {
            $migrated = RoofingListingsContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
                $section->refresh();
            }

            return view('screens.admin.pages.sections.edit-roofing-listings', compact('page', 'section'));
        }

        if ($section->type === 'roofing_hero' || $section->slug === 'roofing-hero') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RoofingHeroContent::migrateSettings($s),
                [
                    'formId' => 'roofing-hero-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Hero image / video',
                    'imagesOnly' => false,
                    'insertCtaId' => 'insert-estimate-cta',
                    'insertCtaLabel' => 'Insert Estimate CTA',
                    'insertCtaHtml' => '<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>',
                ]
            );
        }

        if ($section->type === 'roofing_projects' || $section->slug === 'roofing-projects') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RoofingProjectsContent::migrateSettings($s),
                [
                    'formId' => 'roofing-projects-form',
                    'attributeSchema' => SectionAttributeRegistry::roofingProjects(),
                    'attributesRootId' => 'roofing-projects-attributes',
                ]
            );
        }

        if ($section->type === 'roofing_faq' || $section->slug === 'roofing-faq') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RoofingFaqContent::migrateSettings($s),
                [
                    'formId' => 'roofing-faq-form',
                    'attributeSchema' => SectionAttributeRegistry::roofingFaq(),
                    'attributesRootId' => 'roofing-faq-attributes',
                ]
            );
        }

        if ($section->type === 'roofing_cta' || $section->slug === 'roofing-cta') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RoofingCtaContent::migrateSettings($s),
                [
                    'formId' => 'roofing-cta-form',
                    'insertCtaId' => 'insert-estimate-cta',
                    'insertCtaLabel' => 'Insert Estimate CTA',
                    'insertCtaHtml' => '<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-primary text-primary-foreground hover:bg-accent" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>',
                ]
            );
        }

        if ($section->type === 'property_damage_restoration' || $section->slug === 'property-damage-restoration') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => PropertyDamageContent::migrateSettings($s),
                [
                    'formId' => 'property-damage-form',
                    'contentLabel' => 'Content',
                    'hasDisclaimer' => true,
                    'disclaimerLabel' => 'Disclaimer',
                ]
            );
        }

        if ($section->type === 'why_san_souci' || $section->slug === 'why-san-souci') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => WhySanSouciContent::migrateSettings($s),
                [
                    'formId' => 'why-san-souci-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Image',
                    'imagesOnly' => true,
                    'attributeSchema' => SectionAttributeRegistry::whySanSouci(),
                    'attributesRootId' => 'why-san-souci-attributes',
                ]
            );
        }

        if ($section->type === 'beyond_the_roof' || $section->slug === 'beyond-the-roof') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => BeyondTheRoofContent::migrateSettings($s),
                [
                    'formId' => 'beyond-the-roof-form',
                    'hasFooter' => false,
                    'attributeSchema' => SectionAttributeRegistry::beyondTheRoof(),
                    'attributesRootId' => 'beyond-the-roof-also-links',
                ]
            );
        }

        if ($section->type === 'selected_work' || $section->slug === 'selected-work') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => SelectedWorkContent::migrateSettings($s),
                [
                    'formId' => 'selected-work-form',
                    'hasFooter' => true,
                    'footerLabel' => 'Closing note',
                    'attributeSchema' => SectionAttributeRegistry::selectedWork(),
                    'attributesRootId' => 'selected-work-attributes',
                    'insertCtaId' => 'insert-gallery-cta',
                    'insertCtaLabel' => 'Insert Gallery CTA',
                    'insertCtaHtml' => '<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 border border-current hover:bg-foreground hover:text-background" href="/our-work">View the full gallery<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>',
                ]
            );
        }

        if ($section->type === 'how_projects_work' || $section->slug === 'how-projects-work') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => HowProjectsWorkContent::migrateSettings($s),
                [
                    'formId' => 'how-projects-work-form',
                    'attributeSchema' => SectionAttributeRegistry::howProjectsWork(),
                    'attributesRootId' => 'how-projects-work-attributes',
                ]
            );
        }

        if ($section->type === 'our_work_hero' || $section->slug === 'our-work-hero') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => OurWorkHeroContent::migrateSettings($s),
                [
                    'formId' => 'our-work-hero-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Hero image / video',
                    'imagesOnly' => false,
                ]
            );
        }

        if ($section->type === 'our_work_gallery' || $section->slug === 'our-work-gallery') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => OurWorkGalleryContent::migrateSettings($s),
                [
                    'formId' => 'our-work-gallery-form',
                    'hasContent' => false,
                    'attributeSchema' => SectionAttributeRegistry::ourWorkGallery(),
                    'attributesRootId' => 'our-work-gallery-attributes',
                ]
            );
        }

        if ($section->type === 'our_work_story' || in_array($section->slug, ['our-work-commercial', 'our-work-barn'], true)) {
            $defaults = $section->slug === 'our-work-barn'
                ? OurWorkStoryContent::barnDefaults()
                : OurWorkStoryContent::commercialDefaults();

            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => OurWorkStoryContent::migrateSettings($s, $defaults),
                [
                    'formId' => 'our-work-story-form',
                    'attributeSchema' => SectionAttributeRegistry::ourWorkStory(),
                    'attributesRootId' => 'our-work-story-attributes',
                ]
            );
        }

        if ($section->type === 'about_hero' || $section->slug === 'about-hero') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => AboutHeroContent::migrateSettings($s),
                [
                    'formId' => 'about-hero-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Hero image / video',
                    'imagesOnly' => false,
                ]
            );
        }

        if ($section->type === 'about_intro' || $section->slug === 'about-intro') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => AboutIntroContent::migrateSettings($s),
                [
                    'formId' => 'about-intro-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Image',
                    'imagesOnly' => true,
                ]
            );
        }

        if ($section->type === 'about_values' || $section->slug === 'about-values') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => AboutValuesContent::migrateSettings($s),
                [
                    'formId' => 'about-values-form',
                    'hasContent' => false,
                    'attributeSchema' => SectionAttributeRegistry::aboutValues(),
                    'attributesRootId' => 'about-values-attributes',
                ]
            );
        }

        if ($section->type === 'about_logo' || $section->slug === 'about-logo') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => AboutLogoContent::migrateSettings($s),
                [
                    'formId' => 'about-logo-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Logo',
                    'imagesOnly' => true,
                    'contentLabel' => 'Caption',
                ]
            );
        }

        if ($section->type === 'page_body' || $section->slug === 'page-body') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => array_merge(['content' => ''], $s),
                [
                    'formId' => 'page-body-form',
                    'hasMedia' => false,
                    'contentLabel' => 'Content',
                ]
            );
        }

        if ($section->type === 'contact_intro' || $section->slug === 'contact-intro') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => ContactContent::migrateSettings($s),
                [
                    'formId' => 'contact-intro-form',
                    'attributeSchema' => SectionAttributeRegistry::contactSteps(),
                    'attributesRootId' => 'contact-intro-attributes',
                ]
            );
        }

        if ($section->type === 'restoration_hero' || $section->slug === 'restoration-hero') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RestorationHeroContent::migrateSettings($s),
                [
                    'formId' => 'restoration-hero-form',
                    'hasMedia' => true,
                    'mediaLabel' => 'Hero image / video',
                    'imagesOnly' => false,
                    'insertCtaId' => 'insert-estimate-cta',
                    'insertCtaLabel' => 'Insert Estimate CTA',
                    'insertCtaHtml' => '<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>',
                ]
            );
        }

        if ($section->type === 'restoration_listings' || $section->slug === 'restoration-listings') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RestorationListingsContent::migrateSettings($s),
                [
                    'formId' => 'restoration-listings-form',
                    'hasContent' => false,
                    'attributeSchema' => SectionAttributeRegistry::restorationListings(),
                    'attributesRootId' => 'restoration-listings-attributes',
                ]
            );
        }

        if ($section->type === 'restoration_cta' || $section->slug === 'restoration-cta') {
            return $this->editMigratedCmsSection(
                $page,
                $section,
                fn (array $s) => RestorationCtaContent::migrateSettings($s),
                [
                    'formId' => 'restoration-cta-form',
                    'insertCtaId' => 'insert-estimate-cta',
                    'insertCtaLabel' => 'Insert Estimate CTA',
                    'insertCtaHtml' => '<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-primary text-primary-foreground hover:bg-accent" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>',
                ]
            );
        }

        if ($section->type === 'request_estimate' || $section->slug === 'request-an-estimate') {
            $migrated = EstimateCtaContent::migrateSettings($section->settings ?? []);
            if ($migrated !== ($section->settings ?? [])) {
                $section->update(['settings' => $migrated]);
                $section->refresh();
            }

            return view('screens.admin.pages.sections.edit-request-estimate', [
                'page' => $page,
                'section' => $section,
                'settings' => $section->settings ?? [],
            ]);
        }

        abort(404, 'Unknown section type.');
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $migrate
     * @param  array<string, mixed>  $viewData
     */
    private function editMigratedCmsSection(CmsPage $page, CmsPageSection $section, callable $migrate, array $viewData): View
    {
        $migrated = $migrate($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
            $section->refresh();
        }

        return view('screens.admin.pages.sections.edit-cms-section', array_merge([
            'page' => $page,
            'section' => $section,
            'settings' => $section->settings ?? [],
        ], $viewData));
    }

    public function update(
        Request $request,
        CmsPage $page,
        CmsPageSection $section,
        PageMediaService $media,
        HtmlSanitizer $sanitizer,
        AttributeNormalizer $attributes
    ): RedirectResponse|JsonResponse {
        abort_unless($section->cms_page_id === $page->id, 404);

        if ($section->type === 'hero_banner' || $section->slug === 'hero-banner') {
            $form = UpdateHeroBannerRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateHeroBanner($form, $page, $section, $media, $sanitizer);
        }

        if ($section->type === 'our_approach' || $section->slug === 'our-approach') {
            $form = UpdateOurApproachRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateOurApproach($form, $page, $section, $media, $sanitizer, $attributes);
        }

        if ($section->type === 'roofing_expertise' || $section->slug === 'roofing-expertise') {
            $form = UpdateRoofingExpertiseRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateRoofingExpertise($form, $page, $section, $sanitizer);
        }

        if ($section->type === 'roofing_listings' || $section->slug === 'roofing-listings') {
            $form = UpdateRoofingListingsRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateRoofingListings($form, $page, $section, $media, $attributes);
        }

        if ($section->type === 'request_estimate' || $section->slug === 'request-an-estimate') {
            $form = UpdateRequestEstimateRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateRequestEstimate($form, $page, $section);
        }

        if (in_array($section->type, [
            'roofing_hero', 'roofing_projects', 'roofing_faq', 'roofing_cta', 'property_damage_restoration',
            'why_san_souci', 'beyond_the_roof', 'selected_work', 'how_projects_work',
            'our_work_hero', 'our_work_gallery', 'our_work_story',
            'about_hero', 'about_intro', 'about_values', 'about_logo', 'contact_intro',
            'restoration_hero', 'restoration_listings', 'restoration_cta',
            'page_body',
        ], true)
            || in_array($section->slug, [
                'roofing-hero', 'roofing-projects', 'roofing-faq', 'roofing-cta', 'property-damage-restoration',
                'why-san-souci', 'beyond-the-roof', 'selected-work', 'how-projects-work',
                'our-work-hero', 'our-work-gallery', 'our-work-commercial', 'our-work-barn',
                'about-hero', 'about-intro', 'about-values', 'about-logo', 'contact-intro',
                'restoration-hero', 'restoration-listings', 'restoration-cta',
                'page-body',
            ], true)) {
            $form = UpdateCmsSectionRequest::createFrom($request);
            $form->setContainer(app())->setRedirector(app('redirect'));
            $form->validateResolved();

            return $this->updateCmsTypedSection($form, $page, $section, $media, $sanitizer, $attributes);
        }

        abort(404, 'Unknown section type.');
    }

    private function updateRequestEstimate(
        UpdateRequestEstimateRequest $request,
        CmsPage $page,
        CmsPageSection $section
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $settings = EstimateCtaContent::migrateSettings($section->settings ?? []);

        $settings['eyebrow'] = $validated['eyebrow'];
        $settings['title_lines'] = $validated['title_lines'];
        $settings['text'] = $validated['text'];
        $settings['button_label'] = $validated['button_label'];
        $settings['button_url'] = $validated['button_url'];
        $settings['content'] = $this->buildEstimateCtaHtml($settings);

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => $settings,
        ]);

        return $this->saveResponse($request, $page, $section, 'Request an Estimate saved.');
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function buildEstimateCtaHtml(array $settings): string
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) ($settings['title_lines'] ?? '')) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
        if ($lines === []) {
            $lines = ['Tell us about your project.', "Let's talk about the next step."];
        }

        $heading = '';
        foreach ($lines as $i => $line) {
            $delay = $i * 110;
            $safe = e($line);
            $heading .= "<span class=\"line-mask\"><span style=\"--d: {$delay}ms\">{$safe}</span></span>\n";
        }

        $eyebrow = e((string) ($settings['eyebrow'] ?? 'Request an estimate'));
        $text = e((string) ($settings['text'] ?? ''));
        $label = e((string) ($settings['button_label'] ?? 'Request an Estimate'));
        $url = e((string) ($settings['button_url'] ?? '/contact'));

        return <<<HTML
<div class="grid max-w-7xl items-end gap-10 md:grid-cols-[1.5fr_1fr]">
<div>
<p class="eyebrow text-accent">{$eyebrow}</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl">
{$heading}</h2>
</div>
<div>
<p class="text-base leading-relaxed text-secondary-foreground/80">{$text}</p>
<div class="mt-8">
<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-primary text-primary-foreground hover:bg-accent" href="{$url}">{$label}<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
</div>
</div>
</div>
HTML;
    }

    private function updateCmsTypedSection(
        UpdateCmsSectionRequest $request,
        CmsPage $page,
        CmsPageSection $section,
        PageMediaService $media,
        HtmlSanitizer $sanitizer,
        AttributeNormalizer $attributes
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $type = $section->type;
        $settings = $section->settings ?? [];

        if ($type === 'roofing_hero' || $section->slug === 'roofing-hero') {
            $settings = RoofingHeroContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $mime = $file->getMimeType() ?? '';
                $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
                if ($settings['media_type'] === 'image') {
                    $size = @getimagesize($file->getPathname());
                    if (is_array($size)) {
                        $settings['media_w'] = $size[0];
                        $settings['media_h'] = $size[1];
                    }
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Page Hero saved.';
        } elseif ($type === 'roofing_projects' || $section->slug === 'roofing-projects') {
            $schema = SectionAttributeRegistry::roofingProjects();
            $items = $this->applyAttributeImages(
                is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                $request,
                $schema,
                $media,
                $page->slug,
                $section->slug
            );
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'attributes' => $attributes->normalize($items, $schema),
            ];
            $message = 'Roofing Projects saved.';
        } elseif ($type === 'roofing_faq' || $section->slug === 'roofing-faq') {
            $schema = SectionAttributeRegistry::roofingFaq();
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'attributes' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'Questions saved.';
        } elseif ($type === 'property_damage_restoration' || $section->slug === 'property-damage-restoration') {
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'disclaimer' => $sanitizer->sanitize($validated['disclaimer'] ?? ''),
            ];
            $message = 'Property Damage & Restoration saved.';
        } elseif ($type === 'why_san_souci' || $section->slug === 'why-san-souci') {
            $schema = SectionAttributeRegistry::whySanSouci();
            $settings = WhySanSouciContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $size = @getimagesize($file->getPathname());
                if (is_array($size)) {
                    $settings['media_w'] = $size[0];
                    $settings['media_h'] = $size[1];
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $settings['attributes'] = $attributes->normalize(
                is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                $schema
            );
            $message = 'Why San Souci saved.';
        } elseif ($type === 'beyond_the_roof' || $section->slug === 'beyond-the-roof') {
            $schema = SectionAttributeRegistry::beyondTheRoof();
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'also_links' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'Beyond the Roof saved.';
        } elseif ($type === 'selected_work' || $section->slug === 'selected-work') {
            $schema = SectionAttributeRegistry::selectedWork();
            $items = $this->applyAttributeImages(
                is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                $request,
                $schema,
                $media,
                $page->slug,
                $section->slug
            );
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'footer' => $sanitizer->sanitize($validated['footer'] ?? ''),
                'attributes' => $attributes->normalize($items, $schema),
            ];
            $message = 'Selected Work saved.';
        } elseif ($type === 'how_projects_work' || $section->slug === 'how-projects-work') {
            $schema = SectionAttributeRegistry::howProjectsWork();
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'attributes' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'How Projects Work saved.';
        } elseif ($type === 'our_work_hero' || $section->slug === 'our-work-hero') {
            $settings = OurWorkHeroContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $mime = $file->getMimeType() ?? '';
                $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
                if ($settings['media_type'] === 'image') {
                    $size = @getimagesize($file->getPathname());
                    if (is_array($size)) {
                        $settings['media_w'] = $size[0];
                        $settings['media_h'] = $size[1];
                    }
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Page Hero saved.';
        } elseif ($type === 'our_work_gallery' || $section->slug === 'our-work-gallery') {
            $schema = SectionAttributeRegistry::ourWorkGallery();
            $items = $this->applyAttributeImages(
                is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                $request,
                $schema,
                $media,
                $page->slug,
                $section->slug
            );
            $settings = [
                'attributes' => $attributes->normalize($items, $schema),
            ];
            $message = 'Project Gallery saved.';
        } elseif ($type === 'our_work_story' || in_array($section->slug, ['our-work-commercial', 'our-work-barn'], true)) {
            $schema = SectionAttributeRegistry::ourWorkStory();
            $defaults = $section->slug === 'our-work-barn'
                ? OurWorkStoryContent::barnDefaults()
                : OurWorkStoryContent::commercialDefaults();
            $items = $this->applyAttributeImages(
                is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                $request,
                $schema,
                $media,
                $page->slug,
                $section->slug
            );
            $settings = OurWorkStoryContent::migrateSettings([
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'attributes' => $attributes->normalize($items, $schema),
            ], $defaults);
            $message = 'Story section saved.';
        } elseif ($type === 'about_hero' || $section->slug === 'about-hero') {
            $settings = AboutHeroContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $mime = $file->getMimeType() ?? '';
                $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
                if ($settings['media_type'] === 'image') {
                    $size = @getimagesize($file->getPathname());
                    if (is_array($size)) {
                        $settings['media_w'] = $size[0];
                        $settings['media_h'] = $size[1];
                    }
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Page Hero saved.';
        } elseif ($type === 'about_intro' || $section->slug === 'about-intro') {
            $settings = AboutIntroContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $size = @getimagesize($file->getPathname());
                if (is_array($size)) {
                    $settings['media_w'] = $size[0];
                    $settings['media_h'] = $size[1];
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Who We Are saved.';
        } elseif ($type === 'about_values' || $section->slug === 'about-values') {
            $schema = SectionAttributeRegistry::aboutValues();
            $settings = [
                'attributes' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'Values saved.';
        } elseif ($type === 'about_logo' || $section->slug === 'about-logo') {
            $settings = AboutLogoContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $size = @getimagesize($file->getPathname());
                if (is_array($size)) {
                    $settings['media_w'] = $size[0];
                    $settings['media_h'] = $size[1];
                }
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Logo Band saved.';
        } elseif ($type === 'contact_intro' || $section->slug === 'contact-intro') {
            $schema = SectionAttributeRegistry::contactSteps();
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
                'attributes' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'Contact Intro saved.';
        } elseif ($type === 'page_body' || $section->slug === 'page-body') {
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
            ];
            $message = 'Page Content saved.';
        } elseif ($type === 'restoration_hero' || $section->slug === 'restoration-hero') {
            $settings = RestorationHeroContent::migrateSettings($settings);
            $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

            if ($request->boolean('remove_background_media')) {
                $media->delete($settings['media_path'] ?? null);
                $settings['media_path'] = null;
            }

            if ($request->hasFile('background_media_file')) {
                if ($media->relativeStoragePath($settings['media_path'] ?? null) !== null) {
                    $media->delete($settings['media_path'] ?? null);
                }
                $file = $request->file('background_media_file');
                $settings['media_path'] = $media->store($file, $page->slug, $section->slug);
                $mime = $file->getMimeType() ?? '';
                $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
            }

            $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
            $message = 'Page Hero saved.';
        } elseif ($type === 'restoration_listings' || $section->slug === 'restoration-listings') {
            $schema = SectionAttributeRegistry::restorationListings();
            $settings = [
                'attributes' => $attributes->normalize(
                    is_array($validated[$schema->key] ?? null) ? $validated[$schema->key] : [],
                    $schema
                ),
            ];
            $message = 'Service Listings saved.';
        } elseif ($type === 'restoration_cta' || $section->slug === 'restoration-cta') {
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
            ];
            $message = 'Estimate CTA saved.';
        } else {
            $settings = [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
            ];
            $message = 'Estimate CTA saved.';
        }

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => $settings,
        ]);

        return $this->saveResponse($request, $page, $section, $message);
    }

    private function updateHeroBanner(
        UpdateHeroBannerRequest $request,
        CmsPage $page,
        CmsPageSection $section,
        PageMediaService $media,
        HtmlSanitizer $sanitizer
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $settings = $section->settings ?? $this->defaultHeroSettings();
        $template = $validated['template'];

        $settings['template'] = $template;
        $settings['media_type'] = $validated['media_type'];
        $settings['media_path'] = $media->normalizeUrl($settings['media_path'] ?? null);

        if ($request->boolean('remove_background_media')) {
            $media->delete($settings['media_path'] ?? null);
            $settings['media_path'] = null;
        }

        if ($request->hasFile('background_media_file')) {
            $media->delete($settings['media_path'] ?? null);
            $settings['media_path'] = $media->store(
                $request->file('background_media_file'),
                $page->slug,
                $section->slug
            );

            $mime = $request->file('background_media_file')->getMimeType() ?? '';
            $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
        }

        $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
        $settings['title'] = $template === 'default'
            ? ($validated['title'] ?? '')
            : ($settings['title'] ?? '');

        $settings['buttons'] = [];
        $settings['eyebrow'] = null;
        $settings['heading'] = null;
        $settings['paragraph'] = null;

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => $settings,
        ]);

        return $this->saveResponse($request, $page, $section, 'Hero Banner saved.');
    }

    private function updateOurApproach(
        UpdateOurApproachRequest $request,
        CmsPage $page,
        CmsPageSection $section,
        PageMediaService $media,
        HtmlSanitizer $sanitizer,
        AttributeNormalizer $attributes
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $settings = OurApproachContent::migrateSettings($section->settings ?? []);
        $schema = SectionAttributeRegistry::ourApproach();

        $settings['logo_alt'] = $validated['logo_alt'] ?? ($settings['logo_alt'] ?? 'San Souci Roofing & General Contracting');
        $settings['logo_path'] = $media->normalizeUrl($settings['logo_path'] ?? null);

        if ($request->boolean('remove_logo')) {
            $media->delete($settings['logo_path'] ?? null);
            $settings['logo_path'] = null;
        }

        if ($request->hasFile('logo_file')) {
            $current = $settings['logo_path'] ?? null;
            if ($media->relativeStoragePath($current) !== null) {
                $media->delete($current);
            }
            $settings['logo_path'] = $media->store(
                $request->file('logo_file'),
                $page->slug,
                $section->slug
            );
        }

        $settings['left_content'] = $sanitizer->sanitize($validated['left_content'] ?? '');
        $settings['right_content'] = $sanitizer->sanitize($validated['right_content'] ?? '');
        $settings['attributes'] = $attributes->normalize(
            $validated[$schema->key] ?? [],
            $schema
        );

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => $settings,
        ]);

        return $this->saveResponse($request, $page, $section, 'Our Approach saved.');
    }

    private function updateRoofingExpertise(
        UpdateRoofingExpertiseRequest $request,
        CmsPage $page,
        CmsPageSection $section,
        HtmlSanitizer $sanitizer
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => [
                'content' => $sanitizer->sanitize($validated['content'] ?? ''),
            ],
        ]);

        return $this->saveResponse($request, $page, $section, 'Roofing Expertise saved.');
    }

    private function updateRoofingListings(
        UpdateRoofingListingsRequest $request,
        CmsPage $page,
        CmsPageSection $section,
        PageMediaService $media,
        AttributeNormalizer $attributes
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $schema = SectionAttributeRegistry::roofingListings();
        $items = $validated[$schema->key] ?? [];

        $items = $this->applyAttributeImages(
            is_array($items) ? $items : [],
            $request,
            $schema,
            $media,
            $page->slug,
            $section->slug
        );

        $section->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'settings' => [
                'attributes' => $attributes->normalize($items, $schema),
            ],
        ]);

        return $this->saveResponse($request, $page, $section, 'Roofing Listings saved.');
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    private function applyAttributeImages(
        array $items,
        Request $request,
        AttributeSchema $schema,
        PageMediaService $media,
        string $pageSlug,
        string $sectionSlug
    ): array {
        return app(AttributeImageProcessor::class)->apply(
            $items,
            $request,
            $schema,
            $pageSlug,
            $sectionSlug
        );
    }

    private function saveResponse(
        Request $request,
        CmsPage $page,
        CmsPageSection $section,
        string $message
    ): RedirectResponse|JsonResponse {
        $listingUrl = route('admin.pages.sections.index', $page);
        session()->flash('success', $message);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => $listingUrl,
            ]);
        }

        return redirect()->to($listingUrl);
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultHeroSettings(): array
    {
        return [
            'template' => 'home',
            'media_type' => 'image',
            'media_path' => '/images/construction/barn-lake-home-hero.webp',
            'title' => 'Welcome',
            'content' => HeroBannerContent::originalHomeHtml(),
            'eyebrow' => null,
            'heading' => null,
            'paragraph' => null,
            'buttons' => [],
        ];
    }
}

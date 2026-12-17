<?php

use App\Http\Controllers\Admin\CkeditorUploadController;
use App\Http\Controllers\Admin\DashboardSettingController;
use App\Http\Controllers\Admin\EmailSettingController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\LayoutFooterController;
use App\Http\Controllers\Admin\LayoutHeaderController;
use App\Http\Controllers\Admin\LayoutMenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\EstimateRequestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Models\EstimateRequest;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website (Inertia React — resources/js/screens/web)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/roofing', [PageController::class, 'roofing'])->name('roofing');
Route::get('/siding', [PageController::class, 'siding'])->name('siding');
Route::get('/general-contracting', [PageController::class, 'generalContracting'])->name('general-contracting');
Route::get('/new-construction', [PageController::class, 'newConstruction'])->name('new-construction');
Route::get('/remodeling', [PageController::class, 'remodeling'])->name('remodeling');
Route::get('/decks', [PageController::class, 'decks'])->name('decks');
Route::get('/restoration', [PageController::class, 'restoration'])->name('restoration');
Route::get('/snow-removal', [PageController::class, 'snowRemoval'])->name('snow-removal');
Route::get('/our-work', [PageController::class, 'ourWork'])->name('our-work');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::post('/estimate-requests', [EstimateRequestController::class, 'store'])->name('estimate-requests.store');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::bind('enquiry', fn (string $value) => EstimateRequest::query()->findOrFail($value));

/*
|--------------------------------------------------------------------------
| Admin (screens/admin) + profile in admin theme
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('screens.admin.dashboard.index');
    })->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pages', [AdminPageController::class, 'index'])->name('admin.pages.index');
    Route::get('/pages/create', [AdminPageController::class, 'create'])->name('admin.pages.create');
    Route::get('/pages/template-fields', [AdminPageController::class, 'templateFields'])->name('admin.pages.template-fields');
    Route::post('/pages', [AdminPageController::class, 'store'])->name('admin.pages.store');
    Route::post('/pages/home', [AdminPageController::class, 'storeHome'])->name('admin.pages.store-home');
    Route::post('/pages/roofing', [AdminPageController::class, 'storeRoofing'])->name('admin.pages.store-roofing');
    Route::post('/pages/restoration', [AdminPageController::class, 'storeRestoration'])->name('admin.pages.store-restoration');
    Route::post('/pages/repeated-sections', [AdminPageController::class, 'storeRepeatedSections'])->name('admin.pages.store-repeated-sections');
    Route::post('/pages/contact', [AdminPageController::class, 'storeContact'])->name('admin.pages.store-contact');

    Route::get('/pages/{page}/sections', [PageSectionController::class, 'index'])->name('admin.pages.sections.index');
    Route::post('/pages/{page}/sections/hero-banner', [PageSectionController::class, 'storeHeroBanner'])->name('admin.pages.sections.store-hero');
    Route::post('/pages/{page}/sections/our-approach', [PageSectionController::class, 'storeOurApproach'])->name('admin.pages.sections.store-our-approach');
    Route::post('/pages/{page}/sections/roofing-expertise', [PageSectionController::class, 'storeRoofingExpertise'])->name('admin.pages.sections.store-roofing-expertise');
    Route::post('/pages/{page}/sections/property-damage-restoration', [PageSectionController::class, 'storePropertyDamage'])->name('admin.pages.sections.store-property-damage');
    Route::post('/pages/{page}/sections/why-san-souci', [PageSectionController::class, 'storeWhySanSouci'])->name('admin.pages.sections.store-why-san-souci');
    Route::post('/pages/{page}/sections/beyond-the-roof', [PageSectionController::class, 'storeBeyondTheRoof'])->name('admin.pages.sections.store-beyond-the-roof');
    Route::post('/pages/{page}/sections/selected-work', [PageSectionController::class, 'storeSelectedWork'])->name('admin.pages.sections.store-selected-work');
    Route::post('/pages/{page}/sections/how-projects-work', [PageSectionController::class, 'storeHowProjectsWork'])->name('admin.pages.sections.store-how-projects-work');
    Route::post('/pages/{page}/sections/our-work-hero', [PageSectionController::class, 'storeOurWorkHero'])->name('admin.pages.sections.store-our-work-hero');
    Route::post('/pages/{page}/sections/our-work-commercial', [PageSectionController::class, 'storeOurWorkCommercial'])->name('admin.pages.sections.store-our-work-commercial');
    Route::post('/pages/{page}/sections/our-work-barn', [PageSectionController::class, 'storeOurWorkBarn'])->name('admin.pages.sections.store-our-work-barn');
    Route::post('/pages/{page}/sections/our-work-gallery', [PageSectionController::class, 'storeOurWorkGallery'])->name('admin.pages.sections.store-our-work-gallery');
    Route::post('/pages/{page}/sections/about-hero', [PageSectionController::class, 'storeAboutHero'])->name('admin.pages.sections.store-about-hero');
    Route::post('/pages/{page}/sections/about-intro', [PageSectionController::class, 'storeAboutIntro'])->name('admin.pages.sections.store-about-intro');
    Route::post('/pages/{page}/sections/about-values', [PageSectionController::class, 'storeAboutValues'])->name('admin.pages.sections.store-about-values');
    Route::post('/pages/{page}/sections/about-logo', [PageSectionController::class, 'storeAboutLogo'])->name('admin.pages.sections.store-about-logo');
    Route::post('/pages/{page}/sections/contact-intro', [PageSectionController::class, 'storeContactIntro'])->name('admin.pages.sections.store-contact-intro');
    Route::post('/pages/{page}/sections/default-hero', [PageSectionController::class, 'storeDefaultHero'])->name('admin.pages.sections.store-default-hero');
    Route::post('/pages/{page}/sections/page-body', [PageSectionController::class, 'storePageBody'])->name('admin.pages.sections.store-page-body');
    Route::post('/pages/{page}/sections/roofing-listings', [PageSectionController::class, 'storeRoofingListings'])->name('admin.pages.sections.store-roofing-listings');
    Route::post('/pages/{page}/sections/roofing-hero', [PageSectionController::class, 'storeRoofingHero'])->name('admin.pages.sections.store-roofing-hero');
    Route::post('/pages/{page}/sections/roofing-projects', [PageSectionController::class, 'storeRoofingProjects'])->name('admin.pages.sections.store-roofing-projects');
    Route::post('/pages/{page}/sections/roofing-faq', [PageSectionController::class, 'storeRoofingFaq'])->name('admin.pages.sections.store-roofing-faq');
    Route::post('/pages/{page}/sections/roofing-cta', [PageSectionController::class, 'storeRoofingCta'])->name('admin.pages.sections.store-roofing-cta');
    Route::post('/pages/{page}/sections/restoration-hero', [PageSectionController::class, 'storeRestorationHero'])->name('admin.pages.sections.store-restoration-hero');
    Route::post('/pages/{page}/sections/restoration-listings', [PageSectionController::class, 'storeRestorationListings'])->name('admin.pages.sections.store-restoration-listings');
    Route::post('/pages/{page}/sections/restoration-cta', [PageSectionController::class, 'storeRestorationCta'])->name('admin.pages.sections.store-restoration-cta');
    Route::post('/pages/{page}/sections/request-an-estimate', [PageSectionController::class, 'storeRequestEstimate'])->name('admin.pages.sections.store-request-estimate');
    Route::get('/pages/{page}/sections/{section}/edit', [PageSectionController::class, 'edit'])->name('admin.pages.sections.edit');
    Route::put('/pages/{page}/sections/{section}', [PageSectionController::class, 'update'])->name('admin.pages.sections.update');

    Route::get('/services/categories', [ServiceCategoryController::class, 'index'])->name('admin.service-categories.index');
    Route::get('/services/categories/create', [ServiceCategoryController::class, 'create'])->name('admin.service-categories.create');
    Route::post('/services/categories', [ServiceCategoryController::class, 'store'])->name('admin.service-categories.store');
    Route::get('/services/categories/{category}/edit', [ServiceCategoryController::class, 'edit'])->name('admin.service-categories.edit');
    Route::put('/services/categories/{category}', [ServiceCategoryController::class, 'update'])->name('admin.service-categories.update');
    Route::delete('/services/categories/{category}', [ServiceCategoryController::class, 'destroy'])->name('admin.service-categories.destroy');

    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('admin.enquiries.index');
    Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('admin.enquiries.show');
    Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('admin.enquiries.destroy');

    Route::get('/layouts/header', [LayoutHeaderController::class, 'edit'])->name('admin.layouts.header.edit');
    Route::put('/layouts/header', [LayoutHeaderController::class, 'update'])->name('admin.layouts.header.update');
    Route::get('/layouts/footer', [LayoutFooterController::class, 'edit'])->name('admin.layouts.footer.edit');
    Route::put('/layouts/footer', [LayoutFooterController::class, 'update'])->name('admin.layouts.footer.update');
    Route::get('/layouts/menus/header', [LayoutMenuController::class, 'editHeader'])->name('admin.layouts.menus.header');
    Route::put('/layouts/menus/header', [LayoutMenuController::class, 'updateHeader'])->name('admin.layouts.menus.header.update');
    Route::get('/layouts/menus/footer', [LayoutMenuController::class, 'editFooter'])->name('admin.layouts.menus.footer');
    Route::put('/layouts/menus/footer', [LayoutMenuController::class, 'updateFooter'])->name('admin.layouts.menus.footer.update');

    Route::get('/settings/dashboard', [DashboardSettingController::class, 'edit'])->name('admin.settings.dashboard.edit');
    Route::put('/settings/dashboard', [DashboardSettingController::class, 'update'])->name('admin.settings.dashboard.update');
    Route::get('/settings/email', [EmailSettingController::class, 'edit'])->name('admin.settings.email.edit');
    Route::put('/settings/email', [EmailSettingController::class, 'update'])->name('admin.settings.email.update');

    Route::post('/ckeditor/upload', CkeditorUploadController::class)->name('admin.ckeditor.upload');
});

require __DIR__.'/auth.php';

Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^[a-z0-9]+(?:-[a-z0-9]+)*$')
    ->name('pages.show');

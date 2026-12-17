<?php

namespace App\Providers;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\DashboardSettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.admin.master', function ($view) {
            $view->with('dashboardBranding', app(DashboardSettingsService::class)->branding());
        });

        Route::bind('section', function (string $value, $route) {
            $page = $route->parameter('page');

            if (! $page instanceof CmsPage) {
                $page = CmsPage::query()->where('slug', $page)->firstOrFail();
            }

            return CmsPageSection::query()
                ->where('cms_page_id', $page->id)
                ->where('slug', $value)
                ->firstOrFail();
        });
    }
}


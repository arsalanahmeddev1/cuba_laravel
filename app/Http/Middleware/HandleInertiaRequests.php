<?php

namespace App\Http\Middleware;

use App\Services\Cms\EstimateCtaService;
use App\Services\Cms\ServiceCategoryPageService;
use App\Services\Cms\SiteLayoutService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => config('app.name'),
            'flash' => [
                'estimate_submitted' => fn () => $request->session()->get('estimate_submitted'),
            ],
            'serviceLinks' => fn () => app(ServiceCategoryPageService::class)->navLinks(),
            'estimateCta' => fn () => app(EstimateCtaService::class)->shared(),
            'siteLayout' => fn () => app(SiteLayoutService::class)->shared(),
        ];
    }
}

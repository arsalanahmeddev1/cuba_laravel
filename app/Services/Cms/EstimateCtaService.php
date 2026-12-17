<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class EstimateCtaService
{
    /**
     * @return array{eyebrow: string, title: list<string>, text: string, buttonLabel: string, buttonUrl: string, content: string|null}
     */
    public function shared(): array
    {
        $section = CmsPageSection::query()
            ->where('slug', 'request-an-estimate')
            ->where('status', 'active')
            ->whereHas('page', fn ($q) => $q->where('slug', 'repeated-sections')->where('status', 'active'))
            ->first();

        if (! $section) {
            return EstimateCtaContent::toFrontend(EstimateCtaContent::defaultSettings());
        }

        return EstimateCtaContent::toFrontend($section->settings ?? []);
    }
}

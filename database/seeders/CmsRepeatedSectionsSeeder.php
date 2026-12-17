<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Services\Cms\EstimateCtaContent;
use Illuminate\Database\Seeder;

class CmsRepeatedSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'repeated-sections'],
            [
                'title' => 'Repeated Sections',
                'status' => 'active',
                'meta_title' => 'Repeated Sections',
                'meta_description' => 'Shared sections reused across the website.',
            ]
        );

        $page->sections()->firstOrCreate(
            ['slug' => 'request-an-estimate'],
            [
                'name' => 'Request an Estimate',
                'type' => 'request_estimate',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => EstimateCtaContent::defaultSettings(),
            ]
        );
    }
}

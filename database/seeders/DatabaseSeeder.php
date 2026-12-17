<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            CmsModuleSeeder::class,
            CmsModulePermissionsSeeder::class,
            SiteLayoutSeeder::class,
            DashboardSettingSeeder::class,
            CmsHomeHeroSeeder::class,
            CmsHomeOurApproachSeeder::class,
            CmsHomeRoofingExpertiseSeeder::class,
            CmsHomePropertyDamageSeeder::class,
            CmsHomeWhySanSouciSeeder::class,
            CmsHomeBeyondTheRoofSeeder::class,
            CmsHomeSelectedWorkSeeder::class,
            CmsHomeHowProjectsWorkSeeder::class,
            CmsOurWorkPageSectionsSeeder::class,
            CmsAboutPageSectionsSeeder::class,
            CmsContactPageSectionsSeeder::class,
            CmsRoofingListingsSeeder::class,
            CmsRoofingPageSectionsSeeder::class,
            CmsRestorationPageSectionsSeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            CmsRepeatedSectionsSeeder::class,
        ]);
    }
}

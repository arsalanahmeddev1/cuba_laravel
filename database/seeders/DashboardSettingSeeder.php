<?php

namespace Database\Seeders;

use App\Models\DashboardSetting;
use Illuminate\Database\Seeder;

class DashboardSettingSeeder extends Seeder
{
    public function run(): void
    {
        DashboardSetting::current();
    }
}

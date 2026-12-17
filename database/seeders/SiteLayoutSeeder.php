<?php

namespace Database\Seeders;

use App\Models\SiteLayout;
use Illuminate\Database\Seeder;

class SiteLayoutSeeder extends Seeder
{
    public function run(): void
    {
        SiteLayout::current();
    }
}

<?php

namespace Database\Seeders;

use App\Models\CmsModule;
use Illuminate\Database\Seeder;

class CmsModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Uses updateOrCreate (not only firstOrCreate) so re-seeding repairs wrong parent_id
     * from old data where child route_names were left as top-level rows.
     *
     * Sidebar: only index / "all" listing routes — never create routes; add buttons live on those pages.
     */
    public function run(): void
    {
        CmsModule::updateOrCreate(
            ['route_name' => 'admin.dashboard'],
            [
                'name' => 'Dashboard',
                'icon' => 'fa-solid fa-house',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $layouts = CmsModule::updateOrCreate(
            ['route_name' => 'layouts-module'],
            [
                'name' => 'Layouts',
                'icon' => 'fa-solid fa-table-columns',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.layouts.header.edit'],
            [
                'name' => 'Header',
                'icon' => 'fa-solid fa-heading',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $layouts->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.layouts.footer.edit'],
            [
                'name' => 'Footer',
                'icon' => 'fa-solid fa-shoe-prints',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $layouts->id,
            ]
        );

        $menus = CmsModule::updateOrCreate(
            ['route_name' => 'menus-module'],
            [
                'name' => 'Menus',
                'icon' => 'fa-solid fa-bars',
                'sort_order' => 3,
                'status' => 'active',
                'parent_id' => $layouts->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.layouts.menus.header'],
            [
                'name' => 'Header menu',
                'icon' => 'fa-solid fa-list',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $menus->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.layouts.menus.footer'],
            [
                'name' => 'Footer menu',
                'icon' => 'fa-solid fa-list',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $menus->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.pages.index'],
            [
                'name' => 'Pages',
                'icon' => 'fa-solid fa-file-lines',
                'sort_order' => 3,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $services = CmsModule::updateOrCreate(
            ['route_name' => 'services-module'],
            [
                'name' => 'Services',
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'sort_order' => 4,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.service-categories.index'],
            [
                'name' => 'Categories',
                'icon' => 'fa-solid fa-tags',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $services->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.services.index'],
            [
                'name' => 'All Services',
                'icon' => 'fa-solid fa-list-ul',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $services->id,
            ]
        );

        $blogs = CmsModule::updateOrCreate(
            ['route_name' => 'blogs-module'],
            [
                'name' => 'Blogs',
                'icon' => 'fa-solid fa-book-open',
                'sort_order' => 5,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'blog-categories.index'],
            [
                'name' => 'Blog categories',
                'icon' => 'fa-solid fa-tags',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $blogs->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'blogs.index'],
            [
                'name' => 'All posts',
                'icon' => 'fa-solid fa-list-ul',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $blogs->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.enquiries.index'],
            [
                'name' => 'Enquiries',
                'icon' => 'fa-solid fa-inbox',
                'sort_order' => 6,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $settings = CmsModule::updateOrCreate(
            ['route_name' => 'settings-module'],
            [
                'name' => 'Settings',
                'icon' => 'fa-solid fa-gear',
                'sort_order' => 7,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.dashboard.edit'],
            [
                'name' => 'Dashboard Settings',
                'icon' => 'fa-solid fa-gauge-high',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $settings->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.email.edit'],
            [
                'name' => 'Email Settings',
                'icon' => 'fa-solid fa-envelope',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $settings->id,
            ]
        );

        $allowed = [
            'admin.dashboard',
            'layouts-module',
            'admin.layouts.header.edit',
            'admin.layouts.footer.edit',
            'menus-module',
            'admin.layouts.menus.header',
            'admin.layouts.menus.footer',
            'admin.pages.index',
            'services-module',
            'admin.service-categories.index',
            'admin.services.index',
            'blogs-module',
            'blog-categories.index',
            'blogs.index',
            'admin.enquiries.index',
            'settings-module',
            'admin.settings.dashboard.edit',
            'admin.settings.email.edit',
        ];

        CmsModule::query()
            ->where(function ($q) use ($allowed) {
                $q->whereNotIn('route_name', $allowed)
                    ->orWhereNull('route_name');
            })
            ->delete();
    }
}

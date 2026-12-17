<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use App\Services\Cms\ServiceCategoryContent;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $featuredSlugs = [
            'general-contracting',
            'new-construction',
            'remodeling',
            'siding',
            'decks',
        ];

        $catalog = [
            [
                'slug' => 'general-contracting',
                'name' => 'General Contracting',
                'sort_order' => 1,
                'content_source' => 'category',
                'meta_title' => 'General Contracting',
                'meta_description' => 'General contracting from San Souci: new construction, remodeling, kitchens, bathrooms, millwork, finish carpentry and painting.',
            ],
            [
                'slug' => 'new-construction',
                'name' => 'New Construction',
                'sort_order' => 2,
                'content_source' => 'category',
                'meta_title' => 'New Construction',
                'meta_description' => 'New home construction from San Souci Roofing & General Contracting — from framing to the finished roof.',
            ],
            [
                'slug' => 'remodeling',
                'name' => 'Remodeling',
                'sort_order' => 3,
                'content_source' => 'category',
                'meta_title' => 'Remodeling, Additions & Bathroom Remodeling',
                'meta_description' => 'Home additions, kitchen and bathroom remodeling, interior trim and painting from San Souci Roofing & General Contracting.',
            ],
            [
                'slug' => 'siding',
                'name' => 'Siding',
                'sort_order' => 4,
                'content_source' => 'category',
                'meta_title' => 'Siding Contractor',
                'meta_description' => 'Siding installation and exterior improvements from San Souci Roofing & General Contracting. Request an estimate.',
            ],
            [
                'slug' => 'decks',
                'name' => 'Decks',
                'sort_order' => 5,
                'content_source' => 'category',
                'meta_title' => 'Deck Construction',
                'meta_description' => 'Custom decks, porches and cable-rail outdoor living spaces built by San Souci Roofing & General Contracting.',
            ],
            [
                'slug' => 'restoration',
                'name' => 'Water Damage & Mold Services',
                'sort_order' => 6,
                'content_source' => 'page',
                'meta_title' => 'Water Damage & Mold Services',
                'meta_description' => 'Water damage services, mold-related inquiries, fire damage inquiries and insurance claims assistance from San Souci Roofing & General Contracting.',
            ],
            [
                'slug' => 'snow-removal',
                'name' => 'Snow Removal',
                'sort_order' => 7,
                'content_source' => 'category',
                'meta_title' => 'Snow Removal & Commercial Snow Removal',
                'meta_description' => 'Residential and commercial snow removal from San Souci Roofing & General Contracting. Ask about seasonal service.',
            ],
        ];

        foreach ($catalog as $row) {
            $defaults = ServiceCategoryContent::defaultsForSlug($row['slug']) ?? [];
            $featured = in_array($row['slug'], $featuredSlugs, true);

            ServiceCategory::query()->firstOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'status' => 'active',
                    'sort_order' => $row['sort_order'],
                    'show_in_nav' => true,
                    'featured_on_homepage' => $featured,
                    'content_source' => $row['content_source'],
                    'meta_title' => $row['meta_title'],
                    'meta_description' => $row['meta_description'],
                    'settings' => $defaults,
                ]
            );
        }

        // Promote defaults once when no category is featured yet (legacy rows).
        if (! ServiceCategory::query()->where('featured_on_homepage', true)->exists()) {
            ServiceCategory::query()
                ->whereIn('slug', $featuredSlugs)
                ->update(['featured_on_homepage' => true]);
        }
    }
}

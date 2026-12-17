<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\Cms\ServiceCategoryContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ServiceCategoryContent::allDefaults() as $categorySlug => $defaults) {
            $category = ServiceCategory::query()->where('slug', $categorySlug)->first();
            if (! $category) {
                continue;
            }

            $items = is_array($defaults['services'] ?? null) ? $defaults['services'] : [];
            foreach (array_values($items) as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $title = trim((string) ($item['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                $slug = Str::slug($title) ?: 'service-'.($index + 1);

                Service::query()->firstOrCreate(
                    [
                        'service_category_id' => $category->id,
                        'slug' => $slug,
                    ],
                    [
                        'title' => $title,
                        'status' => 'active',
                        'sort_order' => $index + 1,
                        'heading_lines' => $item['heading_lines'] ?? null,
                        'description' => $item['text'] ?? null,
                        'points' => $item['points'] ?? null,
                        'image_path' => $item['image'] ?? null,
                        'image_alt' => $item['image_alt'] ?? null,
                        'image_w' => isset($item['image_w']) ? (int) $item['image_w'] : null,
                        'image_h' => isset($item['image_h']) ? (int) $item['image_h'] : null,
                    ]
                );
            }

            $settings = is_array($category->settings) ? $category->settings : [];
            if (array_key_exists('services', $settings)) {
                unset($settings['services']);
                $category->update(['settings' => $settings]);
            }
        }
    }
}

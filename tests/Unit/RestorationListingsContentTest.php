<?php

namespace Tests\Unit;

use App\Services\Cms\RestorationListingsContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RestorationListingsContentTest extends TestCase
{
    #[Test]
    public function originals_match_page_and_homepage_copy(): void
    {
        $items = RestorationListingsContent::originalItems();

        $this->assertCount(4, $items);
        $this->assertSame(
            ['Water damage', 'Mold-related services', 'Fire damage services', 'Insurance claims assistance'],
            array_column($items, 'title')
        );
        $this->assertTrue(collect($items)->every(fn (array $item) => ($item['featured'] ?? false) === true));
    }

    #[Test]
    public function featured_home_order_matches_original_homepage(): void
    {
        $items = RestorationListingsContent::originalItems();
        $featured = array_values(array_filter($items, fn (array $item) => ($item['featured'] ?? false) === true));

        usort($featured, function (array $a, array $b): int {
            $ao = (int) ($a['featured_order'] ?? 0);
            $bo = (int) ($b['featured_order'] ?? 0);
            if ($ao === $bo) {
                return 0;
            }
            if ($ao === 0) {
                return 1;
            }
            if ($bo === 0) {
                return -1;
            }

            return $ao <=> $bo;
        });

        $this->assertSame(
            [
                'Insurance Claims Assistance',
                'Water Damage Services',
                'Mold-Related Services',
                'Fire Damage Services',
            ],
            array_map(fn (array $item) => $item['home_title'], $featured)
        );
        $this->assertSame(
            [
                'Help documenting property damage and proposed repair work for your insurer.',
                'Roof leaks, affected finishes, and the repairs needed around them.',
                'Discuss moisture concerns and visible mold so we can clarify the appropriate scope.',
                'Tell us about fire-related damage and ask which repair work we can undertake.',
            ],
            array_map(fn (array $item) => $item['description'], $featured)
        );
    }

    #[Test]
    public function migrate_keeps_custom_items(): void
    {
        $migrated = RestorationListingsContent::migrateSettings([
            'attributes' => [
                [
                    'id' => 'custom-1',
                    'title' => 'Custom',
                    'home_title' => 'Custom Home',
                    'description' => 'Custom description',
                    'heading_lines' => "Line one\nLine two",
                    'body' => 'Body text',
                    'points' => '',
                    'url' => '/restoration#custom',
                    'featured' => false,
                    'featured_order' => 9,
                ],
            ],
        ]);

        $this->assertCount(1, $migrated['attributes']);
        $this->assertSame('Custom', $migrated['attributes'][0]['title']);
        $this->assertFalse($migrated['attributes'][0]['featured']);
    }
}

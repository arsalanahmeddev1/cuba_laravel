<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class OurWorkGalleryContent
{
    /**
     * @return list<array{id: string, label: string}>
     */
    public static function filterOptions(): array
    {
        return [
            ['id' => 'all', 'label' => 'All work'],
            ['id' => 'roofing', 'label' => 'Roofing'],
            ['id' => 'cedar-shake', 'label' => 'Cedar shake'],
            ['id' => 'asphalt-roofing', 'label' => 'Asphalt'],
            ['id' => 'copper-roofing', 'label' => 'Copper'],
            ['id' => 'siding', 'label' => 'Siding'],
            ['id' => 'construction', 'label' => 'New construction'],
            ['id' => 'decks', 'label' => 'Decks'],
            ['id' => 'bathrooms', 'label' => 'Bathrooms'],
            ['id' => 'remodeling', 'label' => 'Remodeling'],
            ['id' => 'painting', 'label' => 'Painting'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            'cedar-shake' => 'Cedar shake',
            'asphalt-roofing' => 'Asphalt',
            'copper-roofing' => 'Copper',
            'siding' => 'Siding',
            'construction' => 'New construction',
            'decks' => 'Decks',
            'bathrooms' => 'Bathrooms',
            'remodeling' => 'Remodeling',
            'painting' => 'Painting',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalGallery(): array
    {
        return [
            [
                'id' => 'our-work-1',
                'image' => '/images/cedar-shake/cedar-shake-estate-aerial.webp',
                'image_alt' => 'Aerial view of a shingle-style home with a natural cedar shake roof and brick chimneys',
                'image_w' => 1206,
                'image_h' => 818,
                'category' => 'cedar-shake',
            ],
            [
                'id' => 'our-work-2',
                'image' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
                'image_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
                'image_w' => 1206,
                'image_h' => 557,
                'category' => 'cedar-shake',
            ],
            [
                'id' => 'our-work-3',
                'image' => '/images/asphalt-roofing/asphalt-roof-aerial.webp',
                'image_alt' => 'Aerial view of a gray architectural asphalt roof on a two-story home',
                'image_w' => 1206,
                'image_h' => 648,
                'category' => 'asphalt-roofing',
            ],
            [
                'id' => 'our-work-4',
                'image' => '/images/asphalt-roofing/brick-home-asphalt-roof.webp',
                'image_alt' => 'Brick home with a charcoal architectural asphalt shingle roof',
                'image_w' => 1206,
                'image_h' => 660,
                'category' => 'asphalt-roofing',
            ],
            [
                'id' => 'our-work-5',
                'image' => '/images/asphalt-roofing/architectural-shingles-chimney.webp',
                'image_alt' => 'Architectural asphalt shingles meeting a stone chimney on a white home',
                'image_w' => 1206,
                'image_h' => 764,
                'category' => 'asphalt-roofing',
            ],
            [
                'id' => 'our-work-6',
                'image' => '/images/copper-roofing/copper-chimney-flashing.webp',
                'image_alt' => 'Custom copper flashing wrapping the base of a brick chimney',
                'image_w' => 1206,
                'image_h' => 860,
                'category' => 'copper-roofing',
            ],
            [
                'id' => 'our-work-7',
                'image' => '/images/copper-roofing/copper-chimney-cap-lake.webp',
                'image_alt' => 'Brick chimney with copper flashing and cap overlooking a lake',
                'image_w' => 1206,
                'image_h' => 830,
                'category' => 'copper-roofing',
            ],
            [
                'id' => 'our-work-8',
                'image' => '/images/siding/colonial-gray-siding.webp',
                'image_alt' => 'Colonial home finished in gray siding with white trim',
                'image_w' => 1206,
                'image_h' => 779,
                'category' => 'siding',
            ],
            [
                'id' => 'our-work-9',
                'image' => '/images/construction/modern-lake-home-rear.webp',
                'image_alt' => 'Rear of a new modern farmhouse with standing-seam metal roof and two levels of decks',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-10',
                'image' => '/images/construction/modern-lake-home-facade.webp',
                'image_alt' => 'Wide view of a new gambrel-roof lake home with wood siding',
                'image_w' => 2000,
                'image_h' => 1020,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-11',
                'image' => '/images/construction/lake-home-stone-wall.webp',
                'image_alt' => 'New lake home above a fieldstone retaining wall',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-12',
                'image' => '/images/construction/lake-home-decks-side.webp',
                'image_alt' => 'Side elevation of a new home with stacked cable-rail decks',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-13',
                'image' => '/images/construction/stone-garage-deck-above.webp',
                'image_alt' => 'Stone-clad garage with a roof deck above',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-14',
                'image' => '/images/construction/covered-patio-wood-siding.webp',
                'image_alt' => 'Covered bluestone patio beneath a deck with vertical wood siding',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-15',
                'image' => '/images/construction/framing-in-progress.webp',
                'image_alt' => 'Aerial view of a home addition being framed',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-16',
                'image' => '/images/construction/deck-addition-in-progress.webp',
                'image_alt' => 'Large deck addition under construction on a multi-level home',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-17',
                'image' => '/images/construction/addition-sheathing.webp',
                'image_alt' => 'Addition being sheathed alongside an existing colonial home',
                'image_w' => 640,
                'image_h' => 360,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-18',
                'image' => '/images/construction/garage-addition-start.webp',
                'image_alt' => 'Site preparation for a garage addition',
                'image_w' => 640,
                'image_h' => 360,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-19',
                'image' => '/images/construction/sunroom-addition.webp',
                'image_alt' => 'New sunroom addition with tall white-framed windows',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-20',
                'image' => '/images/decks/cable-rail-deck-lake-view.webp',
                'image_alt' => 'Composite deck with cable railing overlooking a lake',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-21',
                'image' => '/images/decks/cable-rail-deck-corner.webp',
                'image_alt' => 'Corner of a cable-rail deck with lake view',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-22',
                'image' => '/images/decks/cable-rail-post-detail.webp',
                'image_alt' => 'Detail of a cable railing post and top rail',
                'image_w' => 1500,
                'image_h' => 2000,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-23',
                'image' => '/images/decks/composite-deck-corner-post.webp',
                'image_alt' => 'Mitred corner post on a composite deck',
                'image_w' => 1500,
                'image_h' => 2000,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-24',
                'image' => '/images/decks/covered-porch-deck.webp',
                'image_alt' => 'Covered porch with white railings and columns',
                'image_w' => 2000,
                'image_h' => 1125,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-25',
                'image' => '/images/decks/rear-deck-white-railing.webp',
                'image_alt' => 'Rear deck with white railings across the back of a home',
                'image_w' => 2000,
                'image_h' => 1125,
                'category' => 'decks',
            ],
            [
                'id' => 'our-work-26',
                'image' => '/images/bathrooms/bathroom-freestanding-tub.webp',
                'image_alt' => 'Remodeled bathroom with freestanding tub, white vanity and slate tile floor',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'bathrooms',
            ],
            [
                'id' => 'our-work-27',
                'image' => '/images/remodeling/open-living-room-beams.webp',
                'image_alt' => 'Open living room with exposed wood beams and lake view',
                'image_w' => 2000,
                'image_h' => 1500,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-28',
                'image' => '/images/remodeling/oak-staircase-iron-balusters.webp',
                'image_alt' => 'Oak staircase with iron balusters',
                'image_w' => 360,
                'image_h' => 640,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-29',
                'image' => '/images/remodeling/stair-landing-hardwood.webp',
                'image_alt' => 'Stair landing with hardwood floors',
                'image_w' => 360,
                'image_h' => 640,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-30',
                'image' => '/images/remodeling/bonus-room-finished.webp',
                'image_alt' => 'Finished bonus room with hardwood floors and recessed lighting',
                'image_w' => 640,
                'image_h' => 360,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-31',
                'image' => '/images/remodeling/entry-portico-wood-door.webp',
                'image_alt' => 'Entry portico with stained wood ceiling and wood front door',
                'image_w' => 1144,
                'image_h' => 2000,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-32',
                'image' => '/images/remodeling/oak-front-door.webp',
                'image_alt' => 'Oak four-panel front door with white trim',
                'image_w' => 1500,
                'image_h' => 2000,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-33',
                'image' => '/images/painting/sage-room-finished.webp',
                'image_alt' => 'Freshly painted sage-green room',
                'image_w' => 640,
                'image_h' => 364,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-34',
                'image' => '/images/painting/sage-living-room.webp',
                'image_alt' => 'Sage-green living room after interior painting',
                'image_w' => 640,
                'image_h' => 368,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-35',
                'image' => '/images/painting/sage-room-reading-corner.webp',
                'image_alt' => 'Reading corner in a repainted room',
                'image_w' => 640,
                'image_h' => 368,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-36',
                'image' => '/images/painting/interior-painting-prep.webp',
                'image_alt' => 'Room protected and prepared for interior painting',
                'image_w' => 640,
                'image_h' => 366,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-37',
                'image' => '/images/painting/interior-painting-finish.webp',
                'image_alt' => 'Interior painting nearing completion',
                'image_w' => 640,
                'image_h' => 368,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-38',
                'image' => '/images/painting/painting-supplies.webp',
                'image_alt' => 'Painting supplies set up on site',
                'image_w' => 640,
                'image_h' => 368,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-39',
                'image' => '/images/painting/office-repainted.webp',
                'image_alt' => 'Repainted office',
                'image_w' => 640,
                'image_h' => 366,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-40',
                'image' => '/images/painting/sitting-room-repainted.webp',
                'image_alt' => 'Repainted sitting room',
                'image_w' => 640,
                'image_h' => 360,
                'category' => 'painting',
            ],
            [
                'id' => 'our-work-41',
                'image' => '/images/remodeling/commercial-exterior-before.webp',
                'image_alt' => 'Commercial storefront before exterior finishing',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-42',
                'image' => '/images/remodeling/commercial-interior-preparation.webp',
                'image_alt' => 'Commercial interior during preparation',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-43',
                'image' => '/images/remodeling/commercial-interior-work.webp',
                'image_alt' => 'Commercial interior with wall finishes in progress',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-44',
                'image' => '/images/remodeling/commercial-interior-progress.webp',
                'image_alt' => 'Commercial interior during installation',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-45',
                'image' => '/images/remodeling/commercial-counter-finished.webp',
                'image_alt' => 'Finished commercial counter and interior trim',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-46',
                'image' => '/images/remodeling/commercial-dining-finished.webp',
                'image_alt' => 'Finished dining space with painted paneling and trim',
                'image_w' => 299,
                'image_h' => 168,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-47',
                'image' => '/images/remodeling/commercial-exterior-finished.webp',
                'image_alt' => 'Finished commercial storefront with wood trim',
                'image_w' => 299,
                'image_h' => 245,
                'category' => 'remodeling',
            ],
            [
                'id' => 'our-work-48',
                'image' => '/images/construction/house-completed-exterior.webp',
                'image_alt' => 'Completed light-sided house with an asphalt shingle roof',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-49',
                'image' => '/images/construction/existing-house-in-winter.webp',
                'image_alt' => 'Dark-sided house photographed in winter',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-50',
                'image' => '/images/construction/house-framing-stage.webp',
                'image_alt' => 'House framing under construction',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-51',
                'image' => '/images/construction/barn-framing-on-slab.webp',
                'image_alt' => 'Barn frame under construction on a concrete slab with a ladder against the wall',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-52',
                'image' => '/images/construction/barn-interior-framing-scaffold.webp',
                'image_alt' => 'Interior of a barn frame with exposed rafters, scaffolding and a ladder',
                'image_w' => 225,
                'image_h' => 300,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-53',
                'image' => '/images/construction/barn-framing-with-equipment.webp',
                'image_alt' => 'Barn framing with a tractor and stacked lumber on a site with patchy snow',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-54',
                'image' => '/images/construction/barn-in-snow-weathered-siding.webp',
                'image_alt' => 'Weathered wood barn with snow on its roof in winter',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
            [
                'id' => 'our-work-55',
                'image' => '/images/construction/barn-finished-weathered-siding.webp',
                'image_alt' => 'Finished weathered wood barn with a gray asphalt shingle roof',
                'image_w' => 300,
                'image_h' => 225,
                'category' => 'construction',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'attributes' => self::originalGallery(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::ourWorkGallery();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
            foreach ($settings['attributes'] as &$item) {
                $item['image'] = $media->normalizeUrl($item['image'] ?? null);
            }
            unset($item);
        }

        return $settings;
    }
}

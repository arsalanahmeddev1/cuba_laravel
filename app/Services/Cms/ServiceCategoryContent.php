<?php

namespace App\Services\Cms;

use Illuminate\Support\Str;

class ServiceCategoryContent
{
    public static function defaultsForSlug(string $slug): ?array
    {
        return self::allDefaults()[$slug] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function allDefaults(): array
    {
        return [
            'general-contracting' => self::generalContracting(),
            'new-construction' => self::newConstruction(),
            'remodeling' => self::remodeling(),
            'siding' => self::siding(),
            'decks' => self::decks(),
            'snow-removal' => self::snowRemoval(),
            'restoration' => self::restoration(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function generalContracting(): array
    {
        return [
            'hero_eyebrow' => 'General Contracting',
            'hero_lines' => "Roofing expertise\nwith a broader vision.",
            'hero_intro' => 'Beyond the roof, we handle general contracting, new construction, remodeling, and exterior improvements. Our custom carpentry background carries through millwork, interior trim, kitchens, bathrooms, and painting.',
            'hero_image' => '/images/construction/lake-home-stone-wall.webp',
            'hero_image_alt' => 'New lake home above a fieldstone retaining wall',
            'hero_image_w' => 2000,
            'hero_image_h' => 1500,
            'services' => [
                self::service(
                    'Painting',
                    "Prepared properly,\nfinished cleanly.",
                    'Good painting starts with preparation: protecting floors and furnishings, repairing surfaces and working methodically room by room.',
                    '/images/painting/sage-room-finished.webp',
                    'Freshly painted sage-green room',
                    640,
                    364,
                    "Interior painting\nSurface preparation and protection\nClean, consistent finishes"
                ),
                self::service(
                    'Millwork & high-end finish carpentry',
                    "Doors, entries\nand fine details.",
                    'We take on custom carpentry, millwork, entries, staircases, and interior trim. From kitchen and bathroom woodwork to exterior details, we focus on finishes that belong to the home.',
                    '/images/remodeling/entry-portico-wood-door.webp',
                    'Entry portico with stained wood ceiling and wood front door',
                    1144,
                    2000
                ),
            ],
            'related' => [
                self::related('New Construction', '/new-construction', '/images/construction/modern-lake-home-rear.webp', 'Rear of a new modern farmhouse with standing-seam metal roof and two levels of decks', 2000, 1500),
                self::related('Additions', '/remodeling', '/images/construction/sunroom-addition.webp', 'New sunroom addition with tall white-framed windows', 2000, 1500),
                self::related('Remodeling', '/remodeling', '/images/remodeling/open-living-room-beams.webp', 'Open living room with exposed wood beams and lake view', 2000, 1500),
                self::related('Bathroom Remodeling', '/remodeling', '/images/bathrooms/bathroom-freestanding-tub.webp', 'Remodeled bathroom with freestanding tub, white vanity and slate tile floor', 2000, 1500),
                self::related('Deck Construction', '/decks', '/images/decks/cable-rail-deck-lake-view.webp', 'Composite deck with cable railing overlooking a lake', 2000, 1500),
                self::related('Custom Carpentry & Millwork', '/general-contracting', '/images/remodeling/entry-portico-wood-door.webp', 'Entry portico with stained wood ceiling and wood front door', 1144, 2000),
            ],
            'gallery_title' => 'Painting & carpentry',
            'gallery' => [
                self::galleryItem('/images/remodeling/commercial-counter-finished.webp', 'Finished commercial counter and interior trim', 299, 168),
                self::galleryItem('/images/remodeling/commercial-dining-finished.webp', 'Finished dining space with painted paneling and trim', 299, 168),
                self::galleryItem('/images/painting/sage-living-room.webp', 'Sage-green living room after interior painting', 640, 368),
                self::galleryItem('/images/painting/sage-room-reading-corner.webp', 'Reading corner in a repainted room', 640, 368),
                self::galleryItem('/images/painting/interior-painting-prep.webp', 'Room protected and prepared for interior painting', 640, 366),
                self::galleryItem('/images/painting/office-repainted.webp', 'Repainted office', 640, 366),
                self::galleryItem('/images/painting/sitting-room-repainted.webp', 'Repainted sitting room', 640, 360),
                self::galleryItem('/images/remodeling/oak-front-door.webp', 'Oak four-panel front door with white trim', 1500, 2000),
                self::galleryItem('/images/painting/interior-painting-finish.webp', 'Interior painting nearing completion', 640, 368),
                self::galleryItem('/images/painting/painting-supplies.webp', 'Painting supplies set up on site', 640, 368),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function newConstruction(): array
    {
        return [
            'hero_eyebrow' => 'New Construction',
            'hero_lines' => "From the frame\nto the finished roof.",
            'hero_intro' => 'New construction brings every trade together. With roofing at our core, we build homes with the envelope — roof, siding and decks — treated as carefully as the interior.',
            'hero_image' => '/images/construction/modern-lake-home-rear.webp',
            'hero_image_alt' => 'Rear of a new modern farmhouse with standing-seam metal roof and two levels of decks',
            'hero_image_w' => 2000,
            'hero_image_h' => 1500,
            'services' => [
                self::service(
                    'Building new',
                    "Thoughtful work,\nstart to finish.",
                    'From site work and framing through roofing, siding and outdoor living, we keep the project organized and the details consistent.',
                    '/images/construction/framing-in-progress.webp',
                    'Aerial view of a home addition being framed',
                    2000,
                    1500,
                    "Framing and structure\nRoofing, siding and exterior finishes\nDecks and outdoor living spaces"
                ),
                self::service(
                    'Finished homes',
                    "Designed for\nthe setting.",
                    'Stone, wood and metal combined with care, so a new home sits comfortably in its landscape.',
                    '/images/construction/lake-home-stone-wall.webp',
                    'New lake home above a fieldstone retaining wall',
                    2000,
                    1500
                ),
            ],
            'related' => [],
            'gallery_title' => 'From our projects',
            'gallery' => [
                self::galleryItem('/images/construction/modern-lake-home-facade.webp', 'Wide view of a new gambrel-roof lake home with wood siding', 2000, 1020),
                self::galleryItem('/images/construction/lake-home-decks-side.webp', 'Side elevation of a new home with stacked cable-rail decks', 2000, 1500),
                self::galleryItem('/images/construction/stone-garage-deck-above.webp', 'Stone-clad garage with a roof deck above', 2000, 1500),
                self::galleryItem('/images/construction/covered-patio-wood-siding.webp', 'Covered bluestone patio beneath a deck with vertical wood siding', 2000, 1500),
                self::galleryItem('/images/construction/deck-addition-in-progress.webp', 'Large deck addition under construction on a multi-level home', 2000, 1500),
                self::galleryItem('/images/construction/framing-in-progress.webp', 'Aerial view of a home addition being framed', 2000, 1500),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function remodeling(): array
    {
        return [
            'hero_eyebrow' => 'Remodeling & Additions',
            'hero_lines' => "Built with care.\nFinished with attention.",
            'hero_intro' => 'Additions that feel like they were always part of the house, and remodels that make everyday spaces work better.',
            'hero_image' => '/images/remodeling/open-living-room-beams.webp',
            'hero_image_alt' => 'Open living room with exposed wood beams and lake view',
            'hero_image_w' => 2000,
            'hero_image_h' => 1500,
            'services' => [
                self::service(
                    'Additions',
                    "More room,\nsame character.",
                    'From sunrooms to two-story additions, we plan the structure, roofline and exterior so the new space ties naturally into the existing home.',
                    '/images/construction/sunroom-addition.webp',
                    'New sunroom addition with tall white-framed windows',
                    2000,
                    1500,
                    "Sunrooms and living space\nGarage and second-story additions\nRooflines matched to the existing home"
                ),
                self::service(
                    'Bathroom remodeling',
                    "A calm, well-made\nbathroom.",
                    'Bathrooms reward careful planning. We handle layout, fixtures, tile and finishes with the precision these small, hard-working rooms need.',
                    '/images/bathrooms/bathroom-freestanding-tub.webp',
                    'Remodeled bathroom with freestanding tub, white vanity and slate tile floor',
                    2000,
                    1500
                ),
                self::service(
                    'Interior remodeling',
                    "Spaces that work\nfor how you live.",
                    'We work on kitchens, bathrooms, bonus rooms, staircases, and open living spaces. Custom carpentry, interior trim, and painting help bring the finished spaces together.',
                    '/images/remodeling/bonus-room-finished.webp',
                    'Finished bonus room with hardwood floors and recessed lighting',
                    640,
                    360
                ),
            ],
            'related' => [],
            'gallery_title' => 'From our projects',
            'gallery' => [
                self::galleryItem('/images/remodeling/commercial-interior-preparation.webp', 'Commercial interior during preparation', 299, 168),
                self::galleryItem('/images/remodeling/commercial-interior-work.webp', 'Commercial interior with wall finishes in progress', 299, 168),
                self::galleryItem('/images/remodeling/commercial-counter-finished.webp', 'Finished commercial counter and interior trim', 299, 168),
                self::galleryItem('/images/remodeling/commercial-dining-finished.webp', 'Finished dining space with painted paneling and trim', 299, 168),
                self::galleryItem('/images/construction/addition-sheathing.webp', 'Addition being sheathed alongside an existing colonial home', 640, 360),
                self::galleryItem('/images/construction/garage-addition-start.webp', 'Site preparation for a garage addition', 640, 360),
                self::galleryItem('/images/remodeling/oak-staircase-iron-balusters.webp', 'Oak staircase with iron balusters', 360, 640),
                self::galleryItem('/images/remodeling/stair-landing-hardwood.webp', 'Stair landing with hardwood floors', 360, 640),
                self::galleryItem('/images/remodeling/bonus-room-finished.webp', 'Finished bonus room with hardwood floors and recessed lighting', 640, 360),
                self::galleryItem('/images/remodeling/oak-front-door.webp', 'Oak four-panel front door with white trim', 1500, 2000),
                self::galleryItem('/images/remodeling/entry-portico-wood-door.webp', 'Entry portico with stained wood ceiling and wood front door', 1144, 2000),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function siding(): array
    {
        return [
            'hero_eyebrow' => 'Siding',
            'hero_lines' => "An exterior that\nlooks cared for.",
            'hero_intro' => 'Siding shapes how a home presents itself and how well it stands up to the weather. We approach it with the same care as the roof above it.',
            'hero_image' => '/images/siding/colonial-gray-siding.webp',
            'hero_image_alt' => 'Colonial home finished in gray siding with white trim',
            'hero_image_w' => 1206,
            'hero_image_h' => 779,
            'services' => [
                self::service(
                    'Siding installation',
                    "Clean lines,\ncareful finishes.",
                    'From full replacements to sections that need attention, we install siding with attention to trim, corners and the transitions around windows and doors — the details that make an exterior look finished.',
                    '/images/construction/covered-patio-wood-siding.webp',
                    'Covered bluestone patio beneath a deck with vertical wood siding',
                    2000,
                    1500,
                    "Full siding replacement\nTrim, corners and window surrounds\nCoordinated with roofing work when needed"
                ),
                self::service(
                    'Why the exterior matters',
                    "Protection and\ncurb appeal together.",
                    'A well-maintained exterior helps keep moisture out of the walls and gives a home a fresh, cohesive appearance. Pairing siding with roofing work means one team is looking after the whole envelope of the house.',
                    '/images/construction/stone-garage-deck-above.webp',
                    'Stone-clad garage with a roof deck above',
                    2000,
                    1500
                ),
            ],
            'related' => [],
            'gallery_title' => 'From our projects',
            'gallery' => [
                self::galleryItem('/images/siding/colonial-gray-siding.webp', 'Colonial home finished in gray siding with white trim', 1206, 779),
                self::galleryItem('/images/construction/modern-lake-home-facade.webp', 'Wide view of a new gambrel-roof lake home with wood siding', 2000, 1020),
                self::galleryItem('/images/construction/covered-patio-wood-siding.webp', 'Covered bluestone patio beneath a deck with vertical wood siding', 2000, 1500),
                self::galleryItem('/images/construction/lake-home-decks-side.webp', 'Side elevation of a new home with stacked cable-rail decks', 2000, 1500),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function decks(): array
    {
        return [
            'hero_eyebrow' => 'Decks',
            'hero_lines' => "Outdoor spaces,\nbuilt to be used.",
            'hero_intro' => 'Decks and porches that extend your living space outdoors — framed solidly, detailed cleanly and designed around the view.',
            'hero_image' => '/images/decks/rear-deck-white-railing.webp',
            'hero_image_alt' => 'Rear deck with white railings across the back of a home',
            'hero_image_w' => 2000,
            'hero_image_h' => 1125,
            'services' => [
                self::service(
                    'Deck construction',
                    "Clean details\nat every corner.",
                    'Mitred posts, tight cable railing and well-planned framing are what make a deck look and feel finished.',
                    '/images/decks/cable-rail-post-detail.webp',
                    'Detail of a cable railing post and top rail',
                    1500,
                    2000,
                    "Composite and wood decking\nCable and traditional railings\nMulti-level decks and stairs"
                ),
                self::service(
                    'Porches',
                    "A front porch\nwith presence.",
                    'Covered porches with columns, railings and trim that suit the style of the house.',
                    '/images/decks/covered-porch-deck.webp',
                    'Covered porch with white railings and columns',
                    2000,
                    1125
                ),
            ],
            'related' => [],
            'gallery_title' => 'From our projects',
            'gallery' => [
                self::galleryItem('/images/decks/rear-deck-white-railing.webp', 'Rear deck with white railings across the back of a home', 2000, 1125),
                self::galleryItem('/images/decks/cable-rail-deck-lake-view.webp', 'Composite deck with cable railing overlooking a lake', 2000, 1500),
                self::galleryItem('/images/decks/cable-rail-deck-corner.webp', 'Corner of a cable-rail deck with lake view', 2000, 1500),
                self::galleryItem('/images/decks/composite-deck-corner-post.webp', 'Mitred corner post on a composite deck', 1500, 2000),
                self::galleryItem('/images/decks/covered-porch-deck.webp', 'Covered porch with white railings and columns', 2000, 1125),
                self::galleryItem('/images/construction/lake-home-decks-side.webp', 'Side elevation of a new home with stacked cable-rail decks', 2000, 1500),
                self::galleryItem('/images/construction/deck-addition-in-progress.webp', 'Large deck addition under construction on a multi-level home', 2000, 1500),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function snowRemoval(): array
    {
        return [
            'hero_eyebrow' => 'Snow Removal',
            'hero_lines' => "Clear driveways,\nclear lots, all season.",
            'hero_intro' => 'Snow removal is part of the San Souci family of services — right in the parent company’s name. We look after residential driveways and commercial properties through the winter.',
            'hero_image' => '',
            'hero_image_alt' => '',
            'hero_image_w' => null,
            'hero_image_h' => null,
            'services' => [
                self::service(
                    'Residential snow removal',
                    "Your driveway,\ntaken care of.",
                    "Let us know about your property and the kind of service you're looking for, and we'll talk through options for the season.",
                    null,
                    null,
                    null,
                    null,
                    "Driveways and walkways\nSeasonal arrangements\nTell us your property details in the form"
                ),
                self::service(
                    'Commercial snow removal',
                    "Keeping properties\nopen and accessible.",
                    'For businesses and commercial properties, share the size of the lot and what needs clearing so we can discuss a plan that fits.',
                ),
            ],
            'related' => [],
            'gallery_title' => '',
            'gallery' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function restoration(): array
    {
        return [
            'hero_eyebrow' => 'Water Damage & Mold Services',
            'hero_lines' => '',
            'hero_intro' => '',
            'hero_image' => '',
            'hero_image_alt' => '',
            'hero_image_w' => null,
            'hero_image_h' => null,
            'services' => [],
            'related' => [],
            'gallery_title' => '',
            'gallery' => [],
        ];
    }

    /**
     * Build PageHero foreground HTML for CKEditor (classes match ServicePage / PageHero).
     *
     * @param  list<string>|string  $lines
     */
    public static function heroContentHtml(string $eyebrow, array|string $lines, string $intro, bool $hasMedia = true): string
    {
        if (is_array($lines)) {
            $lineList = $lines;
        } else {
            $split = preg_split('/\r\n|\r|\n/', (string) $lines);
            $lineList = is_array($split) ? $split : [];
        }

        $lineList = array_values(array_filter(array_map('trim', $lineList), fn ($line) => $line !== ''));

        $heading = '';
        foreach ($lineList as $i => $line) {
            $delay = $i * 110;
            $safe = e($line);
            $heading .= '<span class="line-mask"><span style="--d: '.$delay.'ms">'.$safe.'</span></span>'."\n";
        }

        $eyebrowSafe = e($eyebrow);
        $introSafe = e($intro);
        $cta = self::estimateCtaHtml($hasMedia);

        if ($hasMedia) {
            return <<<HTML
<p class="eyebrow text-ink-foreground/75">{$eyebrowSafe}</p>
<h1 class="mt-5 text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl max-w-4xl">
{$heading}</h1>
<p class="mt-7 max-w-xl text-base leading-relaxed text-ink-foreground/85 sm:text-lg">{$introSafe}</p>
<div class="mt-9 flex flex-wrap gap-3">
{$cta}
</div>
HTML;
        }

        return <<<HTML
<p class="eyebrow text-ink-foreground/60">{$eyebrowSafe}</p>
<h1 class="mt-6 max-w-4xl text-5xl leading-[1.02] sm:text-6xl md:text-7xl">
{$heading}</h1>
<p class="mt-8 max-w-xl text-base leading-relaxed text-ink-foreground/75 sm:text-lg">{$introSafe}</p>
<div class="mt-10 flex flex-wrap gap-3">
{$cta}
</div>
HTML;
    }

    public static function estimateCtaHtml(bool $light = true): string
    {
        $classes = $light
            ? 'group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground'
            : 'group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-primary text-primary-foreground hover:bg-accent';

        return '<a class="'.$classes.'" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>';
    }

    /**
     * Ensure settings include CKEditor hero content; migrate legacy eyebrow/lines/intro.
     *
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $media = app(PageMediaService::class);
        $settings['hero_image'] = $media->normalizeUrl($settings['hero_image'] ?? null);
        $hasMedia = filled($settings['hero_image'] ?? null);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $eyebrow = (string) ($settings['hero_eyebrow'] ?? '');
            $lines = (string) ($settings['hero_lines'] ?? '');
            $intro = (string) ($settings['hero_intro'] ?? '');
            if ($eyebrow !== '' || $lines !== '' || $intro !== '') {
                $settings['content'] = self::heroContentHtml($eyebrow, $lines, $intro, $hasMedia);
            }
        }

        return $settings;
    }

    /**
     * @return array<string, mixed>
     */
        private static function service(
        string $title,
        string $headingLines,
        string $text,
        ?string $image = null,
        ?string $imageAlt = null,
        ?int $imageW = null,
        ?int $imageH = null,
        ?string $points = null
    ): array {
        $item = [
            'id' => (string) Str::ulid(),
            'title' => $title,
            'heading_lines' => $headingLines,
            'text' => $text,
            'points' => $points,
            'image' => $image ?? '',
            'image_alt' => $imageAlt ?? '',
            'image_w' => $imageW,
            'image_h' => $imageH,
        ];

        return $item;
    }

    /**
     * @return array<string, mixed>
     */
    private static function related(
        string $title,
        string $url,
        string $image,
        string $imageAlt,
        int $imageW,
        int $imageH
    ): array {
        return [
            'id' => (string) Str::ulid(),
            'title' => $title,
            'url' => $url,
            'image' => $image,
            'image_alt' => $imageAlt,
            'image_w' => $imageW,
            'image_h' => $imageH,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function galleryItem(string $image, string $imageAlt, int $imageW, int $imageH): array
    {
        return [
            'id' => (string) Str::ulid(),
            'image' => $image,
            'image_alt' => $imageAlt,
            'image_w' => $imageW,
            'image_h' => $imageH,
        ];
    }
}
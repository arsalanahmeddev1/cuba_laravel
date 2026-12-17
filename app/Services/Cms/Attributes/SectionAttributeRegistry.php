<?php

namespace App\Services\Cms\Attributes;

/**
 * Maps CMS section types to their repeatable attribute schemas.
 *
 * Add new section schemas here so every CMS repeater shares one architecture.
 */
final class SectionAttributeRegistry
{
    /**
     * @return array<string, AttributeSchema>
     */
    public static function all(): array
    {
        return [
            'our_approach' => self::ourApproach(),
            'roofing_listings' => self::roofingListings(),
            'roofing_projects' => self::roofingProjects(),
            'roofing_faq' => self::roofingFaq(),
            'property_damage_restoration' => self::propertyDamage(),
            'restoration_listings' => self::restorationListings(),
            'why_san_souci' => self::whySanSouci(),
            'beyond_the_roof' => self::beyondTheRoof(),
            'selected_work' => self::selectedWork(),
            'how_projects_work' => self::howProjectsWork(),
            'our_work_gallery' => self::ourWorkGallery(),
            'our_work_story' => self::ourWorkStory(),
            'about_values' => self::aboutValues(),
            'contact_intro' => self::contactSteps(),
        ];
    }

    public static function for(string $sectionType): ?AttributeSchema
    {
        return self::all()[$sectionType] ?? null;
    }

    /**
     * Service category page — service / content blocks under the hero.
     */
    public static function categoryServices(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'services',
            'label' => 'Services',
            'item_label' => 'Service',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Label',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'heading_lines',
                    'type' => 'textarea',
                    'label' => 'Heading lines',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => 'One line per break',
                ],
                [
                    'name' => 'text',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 5000,
                ],
                [
                    'name' => 'points',
                    'type' => 'textarea',
                    'label' => 'Points',
                    'required' => false,
                    'max' => 5000,
                    'placeholder' => 'One point per line',
                ],
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => false,
                    'max' => 255,
                ],
            ],
        ]);
    }

    /**
     * Service category page — related category cards.
     */
    public static function categoryRelated(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'related',
            'label' => 'Related categories',
            'item_label' => 'Related category',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'Link URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => '/new-construction',
                ],
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => false,
                    'max' => 255,
                ],
            ],
        ]);
    }

    /**
     * Service category page — gallery images.
     */
    public static function categoryGallery(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'gallery',
            'label' => 'Gallery',
            'item_label' => 'Image',
            'help' => '',
            'fields' => [
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => true,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => false,
                    'max' => 255,
                ],
            ],
        ]);
    }

    public static function ourApproach(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Service list',
            'item_label' => 'Service',
            'help' => '',
            'fields' => [
                [
                    'name' => 'text',
                    'type' => 'text',
                    'label' => 'Label',
                    'required' => true,
                    'max' => 120,
                    'placeholder' => 'e.g. ROOFING',
                ],
            ],
        ]);
    }

    /**
     * Single source for /roofing specialties and homepage Roofing Expertise cards.
     */
    public static function roofingListings(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Roofing items',
            'item_label' => 'Roofing item',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 2000,
                ],
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => false,
                    'max' => 255,
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'Link URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => '/roofing#cedar-shake',
                ],
                [
                    'name' => 'featured',
                    'type' => 'checkbox',
                    'label' => 'Featured on Homepage',
                    'required' => false,
                ],
                [
                    'name' => 'heading_lines',
                    'type' => 'textarea',
                    'label' => 'Detail heading lines',
                    'required' => false,
                    'max' => 500,
                    'placeholder' => "One line per break",
                ],
                [
                    'name' => 'body',
                    'type' => 'textarea',
                    'label' => 'Detail body',
                    'required' => false,
                    'max' => 20000,
                ],
                [
                    'name' => 'points',
                    'type' => 'textarea',
                    'label' => 'Detail points',
                    'required' => false,
                    'max' => 5000,
                    'placeholder' => 'One point per line',
                ],
                [
                    'name' => 'short',
                    'type' => 'text',
                    'label' => 'CTA short label',
                    'required' => false,
                    'max' => 80,
                ],
                [
                    'name' => 'second_image',
                    'type' => 'image',
                    'label' => 'Secondary image',
                    'required' => false,
                ],
                [
                    'name' => 'second_image_alt',
                    'type' => 'text',
                    'label' => 'Secondary image alt text',
                    'required' => false,
                    'max' => 255,
                ],
            ],
        ]);
    }

    public static function roofingProjects(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Gallery images',
            'item_label' => 'Image',
            'help' => '',
            'fields' => [
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => true,
                    'max' => 255,
                ],
            ],
        ]);
    }

    public static function roofingFaq(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Questions',
            'item_label' => 'Question',
            'help' => '',
            'fields' => [
                [
                    'name' => 'question',
                    'type' => 'text',
                    'label' => 'Question',
                    'required' => true,
                    'max' => 500,
                ],
                [
                    'name' => 'answer',
                    'type' => 'textarea',
                    'label' => 'Answer',
                    'required' => true,
                    'max' => 5000,
                ],
            ],
        ]);
    }

    /**
     * Legacy homepage-only schema (cards now come from restoration_listings featured items).
     */
    public static function propertyDamage(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Service listings',
            'item_label' => 'Service',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 2000,
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'Destination URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => '/restoration',
                ],
            ],
        ]);
    }

    /**
     * Homepage Why San Souci numbered feature list.
     */
    public static function whySanSouci(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Features',
            'item_label' => 'Feature',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 2000,
                ],
            ],
        ]);
    }

    /**
     * Homepage Beyond the Roof — “Also” links under the featured category cards.
     */
    public static function beyondTheRoof(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'also_links',
            'label' => 'Also links',
            'item_label' => 'Link',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Link text',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => '/restoration',
                ],
            ],
        ]);
    }

    /**
     * Homepage Selected Work photo grid.
     */
    public static function selectedWork(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Project photos',
            'item_label' => 'Photo',
            'help' => '',
            'fields' => [
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => true,
                    'max' => 255,
                ],
            ],
        ]);
    }

    /**
     * Homepage How projects work steps (number = display order).
     */
    public static function howProjectsWork(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Steps',
            'item_label' => 'Step',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 2000,
                ],
            ],
        ]);
    }

    /**
     * Our Work page — filterable project photos.
     */
    public static function ourWorkGallery(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Project photos',
            'item_label' => 'Photo',
            'help' => '',
            'fields' => [
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => true,
                    'max' => 255,
                ],
                [
                    'name' => 'category',
                    'type' => 'select',
                    'label' => 'Category',
                    'required' => true,
                    'options' => \App\Services\Cms\OurWorkGalleryContent::categoryOptions(),
                ],
            ],
        ]);
    }

    /**
     * Our Work page — sequential story galleries (commercial / barn).
     */
    public static function ourWorkStory(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Story photos',
            'item_label' => 'Photo',
            'help' => '',
            'fields' => [
                [
                    'name' => 'image',
                    'type' => 'image',
                    'label' => 'Image',
                    'required' => false,
                ],
                [
                    'name' => 'image_alt',
                    'type' => 'text',
                    'label' => 'Image alt text',
                    'required' => true,
                    'max' => 255,
                ],
            ],
        ]);
    }

    /**
     * About page — values band (title + description).
     */
    public static function aboutValues(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Values',
            'item_label' => 'Value',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Description',
                    'required' => true,
                    'max' => 2000,
                ],
            ],
        ]);
    }

    /**
     * Contact page — process steps under the intro.
     */
    public static function contactSteps(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Steps',
            'item_label' => 'Step',
            'help' => '',
            'fields' => [
                [
                    'name' => 'text',
                    'type' => 'text',
                    'label' => 'Step text',
                    'required' => true,
                    'max' => 255,
                ],
            ],
        ]);
    }

    /**
     * Single source for /restoration service blocks and homepage Property Damage cards.
     */
    public static function restorationListings(): AttributeSchema
    {
        return AttributeSchema::fromArray([
            'key' => 'attributes',
            'label' => 'Services',
            'item_label' => 'Service',
            'help' => '',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Title',
                    'required' => true,
                    'max' => 160,
                ],
                [
                    'name' => 'home_title',
                    'type' => 'text',
                    'label' => 'Homepage title',
                    'required' => false,
                    'max' => 160,
                ],
                [
                    'name' => 'description',
                    'type' => 'textarea',
                    'label' => 'Homepage description',
                    'required' => true,
                    'max' => 2000,
                ],
                [
                    'name' => 'heading_lines',
                    'type' => 'textarea',
                    'label' => 'Heading lines',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => 'One line per break',
                ],
                [
                    'name' => 'body',
                    'type' => 'textarea',
                    'label' => 'Body',
                    'required' => true,
                    'max' => 20000,
                ],
                [
                    'name' => 'points',
                    'type' => 'textarea',
                    'label' => 'Points',
                    'required' => false,
                    'max' => 5000,
                    'placeholder' => 'One point per line',
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'Destination URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => '/restoration#water-damage',
                ],
                [
                    'name' => 'featured',
                    'type' => 'checkbox',
                    'label' => 'Featured on Homepage',
                    'required' => false,
                ],
                [
                    'name' => 'featured_order',
                    'type' => 'number',
                    'label' => 'Homepage order',
                    'required' => false,
                ],
            ],
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteLayout extends Model
{
    protected $fillable = [
        'site_name',
        'header_logo_path',
        'favicon_path',
        'header_button_label',
        'header_button_url',
        'footer_logo_path',
        'footer_paragraph',
        'footer_parent_line',
        'footer_contact_text',
        'footer_button_label',
        'footer_button_url',
        'header_menu',
        'footer_menu',
    ];

    protected function casts(): array
    {
        return [
            'header_menu' => 'array',
            'footer_menu' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], static::defaults());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'San Souci Roofing & General Contracting',
            'header_logo_path' => '/logo/logo.png',
            'favicon_path' => '/favicon.png',
            'header_button_label' => 'Request an Estimate',
            'header_button_url' => '/contact',
            'footer_logo_path' => null,
            'footer_paragraph' => 'Roofing-led general contracting — cedar shake, architectural asphalt and copper roofing, alongside the exterior, remodeling and construction work around it.',
            'footer_parent_line' => 'A division of San Souci Custom Carpentry & Snow Removal Inc.',
            'footer_contact_text' => "Tell us about your property and project — we'll follow up to talk through the next step.",
            'footer_button_label' => 'Request an Estimate',
            'footer_button_url' => '/contact',
            'header_menu' => [
                ['id' => 'hdr-home', 'title' => 'Home', 'url' => '/'],
                ['id' => 'hdr-roofing', 'title' => 'Roofing Services', 'url' => '/roofing'],
                ['id' => 'hdr-services', 'title' => 'Services', 'url' => '#services'],
                ['id' => 'hdr-work', 'title' => 'Our Work', 'url' => '/our-work'],
                ['id' => 'hdr-about', 'title' => 'About', 'url' => '/about'],
                ['id' => 'hdr-contact', 'title' => 'Contact', 'url' => '/contact'],
            ],
            'footer_menu' => [
                ['id' => 'ftr-roofing', 'title' => 'Roofing', 'url' => '/roofing'],
                ['id' => 'ftr-cedar', 'title' => 'Cedar Shake Roofing', 'url' => '/roofing#cedar-shake'],
                ['id' => 'ftr-asphalt', 'title' => 'Architectural Asphalt Roofing', 'url' => '/roofing#asphalt'],
                ['id' => 'ftr-copper', 'title' => 'Copper Roofing', 'url' => '/roofing#copper'],
                ['id' => 'ftr-flashing', 'title' => 'Custom Flashing', 'url' => '/roofing#flashing'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsPage extends Model
{
    public const TEMPLATES = [
        'default' => 'Default',
        'home' => 'Home',
        'about' => 'About',
        'contact' => 'Contact',
        'our-work' => 'Our Work',
        'roofing' => 'Roofing',
        'restoration' => 'Restoration',
        'privacy' => 'Privacy',
        'service-category' => 'Service category',
    ];

    protected $fillable = [
        'title',
        'slug',
        'status',
        'template',
        'meta_title',
        'meta_description',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(CmsPageSection::class)->ordered();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, fn (Builder $query) => $query
            ->where(fn (Builder $query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

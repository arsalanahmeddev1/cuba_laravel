<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
        'sort_order',
        'show_in_nav',
        'featured_on_homepage',
        'content_source',
        'meta_title',
        'meta_description',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'show_in_nav' => 'boolean',
            'featured_on_homepage' => 'boolean',
            'settings' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInNav(Builder $query): Builder
    {
        return $query->active()->where('show_in_nav', true)->orderBy('sort_order')->orderBy('name');
    }

    public function scopeFeaturedOnHomepage(Builder $query): Builder
    {
        return $query->active()
            ->where('featured_on_homepage', true)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, fn (Builder $query) => $query
            ->where(fn (Builder $query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->ordered();
    }

    public function usesCategoryContent(): bool
    {
        return ($this->content_source ?? 'category') === 'category';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

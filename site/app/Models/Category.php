<?php

namespace App\Models;

use App\Support\CategoryCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = [];

    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /** Sub-categories shown on the site (hidden ones left out). */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->whereNotIn('slug', CategoryCatalog::HIDDEN)->orderBy('sort_order');
    }

    /** Categories shown on the site: not in CategoryCatalog::HIDDEN. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereNotIn('slug', CategoryCatalog::HIDDEN);
    }

    public function isHidden(): bool
    {
        return CategoryCatalog::isHidden($this->slug);
    }

    /** Address of the page (a hidden category's address is the cars page, see PageUrls::path()). */
    public function url(): string
    {
        return lroute('category', $this->slug);
    }
}

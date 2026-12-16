<?php

namespace App\Models;

use App\Traits\HasSEO;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Category extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, HasSEO;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'sort_order' => 'integer',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('category_image')->singleFile();
        $this->addMediaCollection('category_og_image')->singleFile();
        $this->addMediaCollection('category_twitter_image')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(100)->height(100)->sharpen(10);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('category_image') ?: null;
    }

    /**
     * Get node depth in hierarchy (0 = Root / Top Level).
     */
    public function getDepth(): int
    {
        $depth = 0;
        $current = $this;
        while ($current->parent_id) {
            $depth++;
            $current = $current->relationLoaded('parent') && $current->parent
                ? $current->parent
                : static::query()->find($current->parent_id);

            if (! $current || $depth > 50) {
                break;
            }
        }

        return $depth;
    }

    /**
     * Recursively retrieve all descendant category IDs (children, grandchildren, etc.).
     * Used to prevent circular tree loops.
     *
     * @return array<int, int>
     */
    public function allDescendantIds(): array
    {
        $ids = [];
        $children = $this->relationLoaded('children') ? $this->children : $this->children()->get();

        foreach ($children as $child) {
            $ids[] = (int) $child->id;
            $ids = array_merge($ids, $child->allDescendantIds());
        }

        return array_values(array_unique($ids));
    }

    /**
     * Generate hierarchical category tree options for dropdown selects.
     *
     * Rules for editing a category ($excludeCategoryId):
     * 1. Target cannot be its own parent.
     * 2. Any descendant (child, grandchild, etc.) cannot be parent (no circular loops).
     * 3. Any node at a lower tree level (depth > targetDepth) cannot be parent.
     * 4. Peer nodes at the same level (depth == targetDepth) and upper-level nodes (depth < targetDepth) CAN be parent.
     *
     * @param int|null $excludeCategoryId Category ID being edited
     * @param bool $onlyActive Whether to include only active categories
     * @return array<int, array{id: int, name: string, depth: int, indent: string, disabled: bool, disabled_reason: string|null, parent_id: int|null}>
     */
    public static function getTreeSelectOptions(?int $excludeCategoryId = null, bool $onlyActive = false): array
    {
        $query = static::query()->orderBy('sort_order')->orderBy('name');
        if ($onlyActive) {
            $query->where('status', 'active');
        }
        $allCategories = $query->get();

        $targetDepth = null;
        $targetDescendantIds = [];

        if ($excludeCategoryId !== null) {
            $target = $allCategories->firstWhere('id', $excludeCategoryId);
            if ($target) {
                // Calculate target's depth within the loaded collection
                $depthCount = 0;
                $curr = $target;
                while ($curr && $curr->parent_id) {
                    $depthCount++;
                    $curr = $allCategories->firstWhere('id', $curr->parent_id);
                    if ($depthCount > 50) {
                        break;
                    }
                }
                $targetDepth = $depthCount;
                $targetDescendantIds = array_map('intval', $target->allDescendantIds());
            }
        }

        $grouped = $allCategories->groupBy(fn ($cat) => (int) ($cat->parent_id ?? 0));
        $options = [];

        $traverse = function (int $parentId, int $depth) use (
            &$traverse,
            &$options,
            $grouped,
            $excludeCategoryId,
            $targetDepth,
            $targetDescendantIds
        ) {
            if (! isset($grouped[$parentId])) {
                return;
            }

            foreach ($grouped[$parentId] as $cat) {
                $catId = (int) $cat->id;
                $isDisabled = false;
                $disabledReason = null;

                if ($excludeCategoryId !== null) {
                    if ($catId === (int) $excludeCategoryId) {
                        $isDisabled = true;
                        $disabledReason = 'Cannot select self';
                    } elseif (in_array($catId, $targetDescendantIds, true)) {
                        $isDisabled = true;
                        $disabledReason = 'Cannot select child/descendant';
                    } elseif ($targetDepth !== null && $depth > $targetDepth) {
                        $isDisabled = true;
                        $disabledReason = 'Cannot select lower-level category';
                    }
                }

                $indent = $depth > 0
                    ? str_repeat("\u{00A0}\u{00A0}\u{00A0}\u{00A0}", $depth - 1) . '↳ '
                    : '';

                $options[] = [
                    'id' => $catId,
                    'name' => $cat->name,
                    'depth' => $depth,
                    'indent' => $indent,
                    'disabled' => $isDisabled,
                    'disabled_reason' => $disabledReason,
                    'parent_id' => $cat->parent_id ? (int) $cat->parent_id : null,
                ];

                $traverse($catId, $depth + 1);
            }
        };

        $traverse(0, 0);

        return $options;
    }
}
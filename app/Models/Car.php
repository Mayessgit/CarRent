<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\CarStatus;
use Database\Factories\CarFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Car extends Model
{
    /** @use HasFactory<CarFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'category_id',
        'description',
        'price_per_day',
        'currency',
        'transmission',
        'fuel_type',
        'seats',
        'doors',
        'registration_number',
        'status',
        'main_image',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'price_per_day' => 'decimal:3',
            'seats' => 'integer',
            'doors' => 'integer',
            'status' => CarStatus::class,
        ];
    }

    public const TRANSMISSIONS = [
        'manual' => 'Manuelle',
        'automatic' => 'Automatique',
    ];

    public const FUEL_TYPES = [
        'petrol' => 'Essence',
        'diesel' => 'Diesel',
        'hybrid' => 'Hybride',
        'electric' => 'Électrique',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->brand.' '.$this->model);
    }

    public function getMainImageUrlAttribute(): string
    {
        return media_url($this->main_image);
    }

    /**
     * All gallery images with the main image first, as absolute URLs.
     *
     * @return array<int, string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $gallery = $this->relationLoaded('images')
            ? $this->images->pluck('image_path')->all()
            : $this->images()->pluck('image_path')->all();

        $urls = collect([$this->main_image, ...$gallery])
            ->filter()
            ->unique()
            ->map(fn (string $path): string => media_url($path))
            ->values()
            ->all();

        return $urls !== [] ? $urls : [media_url(null)];
    }

    public function getTransmissionLabelAttribute(): string
    {
        return self::TRANSMISSIONS[$this->getRawOriginal('transmission') ?? 'manual'] ?? 'Manuelle';
    }

    public function getFuelTypeLabelAttribute(): string
    {
        return self::FUEL_TYPES[$this->getRawOriginal('fuel_type') ?? 'petrol'] ?? 'Essence';
    }

    public function getAverageRatingAttribute(): float
    {
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float) $this->attributes['reviews_avg_rating'], 1);
        }

        return round((float) ($this->reviews_avg_rating ?? $this->reviews()->avg('rating')), 1);
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->status === CarStatus::Available;
    }

    protected function mainImageUrl(): Attribute
    {
        return Attribute::get(fn (): string => media_url($this->main_image));
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', CarStatus::Available->value);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $query) use ($like): void {
            $query->where('brand', 'like', $like)
                ->orWhere('model', 'like', $like)
                ->orWhere('registration_number', 'like', $like)
                ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', $like));
        });
    }

    /**
     * Apply the public catalogue filters coming from the request.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(filled($filters['search'] ?? null), fn (Builder $q) => $q->search($filters['search']))
            ->when(filled($filters['brand'] ?? null), fn (Builder $q) => $q->where('brand', $filters['brand']))
            ->when(filled($filters['category_id'] ?? null), fn (Builder $q) => $q->where('category_id', $filters['category_id']))
            ->when(filled($filters['fuel_type'] ?? null), fn (Builder $q) => $q->where('fuel_type', $filters['fuel_type']))
            ->when(filled($filters['transmission'] ?? null), fn (Builder $q) => $q->where('transmission', $filters['transmission']))
            ->when(filled($filters['seats'] ?? null), fn (Builder $q) => $q->where('seats', '>=', (int) $filters['seats']))
            ->when(filled($filters['min_price'] ?? null), fn (Builder $q) => $q->where('price_per_day', '>=', $filters['min_price']))
            ->when(filled($filters['max_price'] ?? null), fn (Builder $q) => $q->where('price_per_day', '<=', $filters['max_price']))
            ->when(($filters['availability'] ?? null) === 'available', fn (Builder $q) => $q->available())
            ->when(($filters['availability'] ?? null) === 'rented', fn (Builder $q) => $q->where('status', CarStatus::Rented->value))
            ->when(($filters['sort'] ?? null) === 'price_asc', fn (Builder $q) => $q->orderBy('price_per_day'))
            ->when(($filters['sort'] ?? null) === 'price_desc', fn (Builder $q) => $q->orderByDesc('price_per_day'))
            ->when(($filters['sort'] ?? null) === 'recent', fn (Builder $q) => $q->latest())
            ->when(blank($filters['sort'] ?? null), fn (Builder $q) => $q->orderByDesc('created_at'));
    }

    /**
     * Search cars free for a given period (used by the home page search bar).
     */
    public function scopeFreeBetween(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereDoesntHave('bookings', function (Builder $booking) use ($start, $end): void {
            $booking->whereIn('status', BookingStatus::blocking())
                ->where('start_date', '<', $end->copy()->addDay()->toDateString())
                ->where('end_date', '>=', $start->toDateString());
        });
    }

    public function isFreeBetween(Carbon $start, Carbon $end, ?int $ignoreBookingId = null): bool
    {
        return ! $this->bookings()
            ->whereIn('status', BookingStatus::blocking())
            ->when($ignoreBookingId, fn (Builder $q) => $q->whereKeyNot($ignoreBookingId))
            ->where('start_date', '<', $end->copy()->addDay()->toDateString())
            ->where('end_date', '>=', $start->toDateString())
            ->exists();
    }
}

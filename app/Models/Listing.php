<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Laravel\Scout\Searchable;

class Listing extends Model
{
    use HasFactory, Searchable;

    /**
     * Boot: the marketplace aggregate counts are cached on the index
     * page. Any write to a listing invalidates that cache so the numbers
     * never drift. Kept cheap — the cache key is a plain string, no
     * per-row invalidation, so a burst of edits costs one flush.
     */
    protected static function booted(): void
    {
        $flush = fn () => Cache::forget('marketplace.counts');

        static::created($flush);
        static::updated($flush);
        static::deleted($flush);
    }

    protected $fillable = [
        'title',
        'listing_type',
        'price',
        'category',
        'quantity_value',
        'quantity_unit',
        'condition',
        'description',
        'photo_path',
        'location',
        'contact',
        'status',
        'claimed_by',
        'claimed_at',
        'scheduled_pickup_at',
        'completed_at',
        'claimer_confirmed_pickup_at',
    ];

    protected $casts = [
        'quantity_value' => 'decimal:2',
        'price' => 'decimal:2',
        'claimed_at' => 'datetime',
        'scheduled_pickup_at' => 'datetime',
        'completed_at' => 'datetime',
        'claimer_confirmed_pickup_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function claimer()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }

    public function scopeCategory($query, ?string $category)
    {
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        return $query;
    }

    public function scopeStatus($query, ?string $status)
    {
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        return $query;
    }

    /** Filter by listing type: donation, sale, or all. */
    public function scopeType($query, ?string $type)
    {
        if ($type && $type !== 'all') {
            $query->where('listing_type', $type);
        }

        return $query;
    }

    public function isForSale(): bool
    {
        return $this->listing_type === 'sale';
    }

    public function isDonation(): bool
    {
        return ! $this->isForSale();
    }

    public function typeLabel(): string
    {
        return $this->isForSale() ? 'For sale' : 'Donation';
    }

    /** Short display price, e.g. ₱120 or ₱120.50. Null for donations. */
    public function priceLabel(): ?string
    {
        if (! $this->isForSale() || $this->price === null) {
            return null;
        }

        $amount = (float) $this->price;
        $decimals = $amount == floor($amount) ? 0 : 2;

        return '₱'.number_format($amount, $decimals);
    }

    public function categoryLabel(): string
    {
        return config("kalakalan.categories.{$this->category}.label", 'Other');
    }

    public function categoryAccent(): string
    {
        return config("kalakalan.categories.{$this->category}.accent", '#5B5346');
    }

    public function quantityLabel(): string
    {
        $unit = config("kalakalan.units.{$this->quantity_unit}", $this->quantity_unit);

        return rtrim(rtrim($this->quantity_value, '0'), '.').' '.$unit;
    }

    /**
     * Root-relative via asset() so the URL follows the host and port the request
     * actually arrived on. Storage::disk('public')->url() hard-codes APP_URL,
     * which breaks the moment you serve on 127.0.0.1:8000 instead of localhost.
     */
    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }

    /** Only completed, claimer-confirmed, kg-denominated listings count toward the diversion total. */
    public function scopeDivertedKg($query)
    {
        return $query->where('status', 'completed')
            ->where('quantity_unit', 'kg')
            ->whereNotNull('claimer_confirmed_pickup_at');
    }

    /**
     * Statuses that should appear in search results. `requested` is excluded
     * because a visitor cannot act on it — the poster is still deciding.
     */
    public const SEARCHABLE_STATUSES = ['available', 'claimed', 'completed'];

    /**
     * Scout database-engine query hook. The default engine runs a live
     * query against the listings table, so `shouldBeSearchable()` alone
     * does nothing during a search() call. This scope is what actually
     * filters the result set, keeping the two in sync.
     */
    public function newScoutQuery($builder)
    {
        return $this->newQuery()->whereIn('status', self::SEARCHABLE_STATUSES);
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'listing_type' => $this->listing_type,
            'price' => $this->price,
            'category' => $this->category,
            'location' => $this->location,
            'status' => $this->status,
            'condition' => $this->condition,
            'quantity_value' => $this->quantity_value,
            'quantity_unit' => $this->quantity_unit,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at?->timestamp,
            'updated_at' => $this->updated_at?->timestamp,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return in_array($this->status, ['available', 'claimed', 'completed']);
    }
}

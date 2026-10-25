<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Listing extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'title',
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
    ];

    protected $casts = [
        'quantity_value' => 'decimal:2',
        'claimed_at' => 'datetime',
        'scheduled_pickup_at' => 'datetime',
        'completed_at' => 'datetime',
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

    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }
        return $query;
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
        return rtrim(rtrim($this->quantity_value, '0'), '.') . ' ' . $unit;
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? \Illuminate\Support\Facades\Storage::url($this->photo_path) : null;
    }

    /** Only completed kg-denominated listings count toward the diversion total. */
    public function scopeDivertedKg($query)
    {
        return $query->where('status', 'completed')->where('quantity_unit', 'kg');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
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

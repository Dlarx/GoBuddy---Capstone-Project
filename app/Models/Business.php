<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use SoftDeletes;
    const CATEGORIES = ['hotels', 'restaurant', 'church', 'resorts', 'inns'];
    
    protected $fillable = [
        'name',
        'slug',
        'category',
        'price_min',
        'price_max',
        'description',
        'barangay',
        'province',
        'city',
        'latitude',
        'longitude',
        'hours',
        'directions',
        'directions_struct',
        'photo_path',
        'images',
        'owner_id',
        'contact_person',
        'phone_number',
        'is_visible',
        'is_featured',
        'services',
        'location',
        'is_approved',
        'approval_status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];    

    protected $appends = [
        'location',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }
    
    public function getLocationAttribute(): array
    {
        return [
            "lat" => (float) $this->latitude,
            "lng" => (float) $this->longitude,
        ];
    }

    public function setLocationAttribute(?array $location): void
    {
        if (is_array($location)) {
            $this->attributes['latitude'] = $location['lat'];
            $this->attributes['longitude'] = $location['lng'];
            unset($this->attributes['location']);
        }
    }

    public static function getLatLngAttributes(): array
    {
        return [
            'lat' => 'latitude',
            'lng' => 'longitude',
        ];
    }

    public static function getComputedLocation(): string
    {
        return 'location';
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('approval_status', 'pending');
    }

    // Helper approve/reject methods
    public function approve($adminId = null)
    {
        $this->update([
            'is_approved' => true,
            'approval_status' => 'approved',
            'is_visible' => true,
            'approved_by' => $adminId,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(string $reason = null, $adminId = null)
    {
        $this->update([
            'is_approved' => false,
            'approval_status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_by' => $adminId,
            'approved_at' => null,
        ]);
    }
    
    protected $casts = [
        'location' => 'array',
        'hours' => 'array',       
        'services' => 'array',   
        'directions_struct' => 'array', 
        'is_visible' => 'boolean',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime', 
        'images' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($business) {
            $business->owner_id = Auth::id();
            $business->is_visible = false; // default to hidden until approved
            $business->approval_status = 'pending'; // mark as pending
        });
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

        public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function visitedBy()
    {
        return $this->belongsToMany(User::class, 'visited_places')->withTimestamps();
    }

    public function sentimentSummary()
    {
        return $this->reviews()
            ->selectRaw('sentiment, COUNT(*) as count')
            ->groupBy('sentiment')
            ->pluck('count', 'sentiment');
    }

    public function getFormattedHoursAttribute()
    {
        $days = [
            'monday'    => 'Mon',
            'tuesday'   => 'Tue',
            'wednesday' => 'Wed',
            'thursday'  => 'Thu',
            'friday'    => 'Fri',
            'saturday'  => 'Sat',
            'sunday'    => 'Sun',
        ];
    
        if (!$this->hours || !is_array($this->hours)) {
            return [];
        }
    
        $grouped = [];
        $lastKey = null;
    
        foreach ($days as $dayKey => $shortDay) {
            $dayData = $this->hours[$dayKey] ?? null;
    
            //S kip closed days
            if (!$dayData || empty($dayData['enabled']) || !$dayData['enabled']) {
                $lastKey = null; // break the grouping chain
                continue;
            }
    
            $open = $dayData['open'] ? \Carbon\Carbon::parse($dayData['open'])->format('g:i A') : '';
            $close = $dayData['close'] ? \Carbon\Carbon::parse($dayData['close'])->format('g:i A') : '';
            $hours = "{$open} - {$close}";
    
            if ($lastKey !== null && $grouped[$lastKey]['hours'] === $hours) {
                // extend previous group
                $grouped[$lastKey]['days'][] = $shortDay;
            } else {
                // start new group
                $grouped[] = [
                    'days' => [$shortDay],
                    'hours' => $hours,
                ];
                $lastKey = array_key_last($grouped);
            }
        }
    
        // Format into neat array
        $output = [];
        foreach ($grouped as $item) {
            $daysList = $item['days'];
            $dayLabel = count($daysList) > 1 
                ? reset($daysList) . '-' . end($daysList) 
                : reset($daysList);
    
            $output[] = [
                'day'   => $dayLabel,
                'hours' => $item['hours'],
            ];
        }
    
        return $output;
    }        
}

